<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIController extends Controller
{
    public function generateForm(Request $request)
    {
        try {
            $topic = $request->input('topic', 'collecte de données générales');

            // Analyser la description pour déterminer la disposition
            $fieldsPerRow = 2;
            if (preg_match('/(chaque|un|une|1)\s*(champ)?\s*par\s*ligne/i', $topic)) {
                $fieldsPerRow = 1;
            } elseif (preg_match('/(trois|3)\s*(champs)?\s*par\s*ligne/i', $topic)) {
                $fieldsPerRow = 3;
            } elseif (preg_match('/(deux|2)\s*(champs)?\s*par\s*ligne/i', $topic)) {
                $fieldsPerRow = 2;
            }

            $width = match ($fieldsPerRow) {
                1 => 'full',
                2 => 'half',
                3 => 'third',
                default => 'half',
            };

            $prompt = "Crée un formulaire JSON pour collecter des données sur : $topic.
            Le JSON doit avoir cette structure exacte :
            {
                \"fields\": [
                    {
                        \"label\": \"Nom du champ\",
                        \"type\": \"text\",
                        \"name\": \"nom_champ\",
                        \"required\": true,
                        \"width\": \"$width\"
                    }
                ]
            }
            
            Types acceptés : text, email, number, tel, date, textarea, select, checkbox, password, url, time, datetime-local, month, week, color, range, file, radio
            
            Pour la propriété \"width\" :
            - \"full\" = le champ prend 100% de la largeur (un champ par ligne)
            - \"half\" = le champ prend 50% de la largeur (deux champs par ligne)
            - \"third\" = le champ prend 33.33% de la largeur (trois champs par ligne)
            
            Par défaut, utilise \"$width\" pour tous les champs, sauf pour les champs de type textarea, qui doivent toujours utiliser \"full\".
            Si la description mentionne un nombre de champs (ex: '6 champs'), génère exactement ce nombre de champs.
            Assure-toi que les noms de champs (name) sont uniques et suivent un format comme field_1, field_2, etc.
            
            Retourne UNIQUEMENT le JSON, sans texte avant ou après, sans balises markdown.";

            $response = Http::withoutVerifying()
                ->timeout(30)
                ->withToken(config('services.openai.key'))
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'system', 'content' => 'Tu es un générateur de formulaires JSON. Tu retournes UNIQUEMENT du JSON valide, sans markdown, sans texte explicatif.'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.3,
                ]);

            if ($response->failed()) {
                Log::error('OpenAI API Error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return response()->json([
                    'error' => 'Erreur API OpenAI: ' . $response->status()
                ], 500);
            }

            $content = $response->json('choices.0.message.content');
            
            $content = preg_replace('/```json\s*/', '', $content);
            $content = preg_replace('/```\s*/', '', $content);
            $content = trim($content);

            Log::info('OpenAI Response', ['content' => $content]);

            $form = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('JSON Decode Error', [
                    'error' => json_last_error_msg(),
                    'content' => $content
                ]);
                return response()->json([
                    'error' => 'Format JSON invalide: ' . json_last_error_msg()
                ], 500);
            }

            if (!isset($form['fields']) || !is_array($form['fields'])) {
                Log::error('Invalid form structure', ['form' => $form]);
                return response()->json([
                    'error' => 'Structure de formulaire invalide'
                ], 500);
            }

            return response()->json([
                'form' => $form
            ]);

        } catch (\Exception $e) {
            Log::error('Generate Form Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    // NOUVELLE MÉTHODE POUR GÉNÉRER DES GRAPHIQUES
    public function generateChart(Request $request)
    {
        try {
            $description = $request->input('description', '');

            $prompt = "Génère un graphique basé sur cette description : $description
            
            Le JSON doit avoir cette structure EXACTE :
            {
                \"chartType\": \"bar|line|pie|doughnut|radar|polarArea\",
                \"title\": \"Titre du graphique\",
                \"labels\": [\"Label1\", \"Label2\", \"Label3\"],
                \"datasets\": [
                    {
                        \"label\": \"Nom du dataset\",
                        \"data\": [valeur1, valeur2, valeur3],
                        \"backgroundColor\": [\"#couleur1\", \"#couleur2\", \"#couleur3\"],
                        \"borderColor\": \"#couleur\"
                    }
                ],
                \"options\": {
                    \"responsive\": true,
                    \"maintainAspectRatio\": false
                }
            }
            
            Types de graphiques disponibles :
            - bar : Graphique en barres (vertical)
            - line : Graphique linéaire
            - pie : Graphique circulaire
            - doughnut : Graphique en anneau
            - radar : Graphique radar
            - polarArea : Graphique en aire polaire
            
            Règles importantes :
            1. Génère des données réalistes et cohérentes avec la description
            2. Utilise des couleurs harmonieuses et professionnelles
            3. Pour les graphiques pie/doughnut : un seul dataset avec plusieurs couleurs dans backgroundColor
            4. Pour les graphiques bar/line : peut avoir plusieurs datasets
            5. Les valeurs doivent être numériques
            6. Utilise entre 3 et 8 labels/points de données
            
            Retourne UNIQUEMENT le JSON, sans markdown, sans texte explicatif.";

            $response = Http::withoutVerifying()
                ->timeout(30)
                ->withToken(config('services.openai.key'))
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'system', 'content' => 'Tu es un générateur de configurations de graphiques JSON. Tu retournes UNIQUEMENT du JSON valide compatible avec Chart.js, sans markdown, sans texte explicatif.'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.5,
                ]);

            if ($response->failed()) {
                Log::error('OpenAI API Error for Chart', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return response()->json([
                    'error' => 'Erreur API OpenAI: ' . $response->status()
                ], 500);
            }

            $content = $response->json('choices.0.message.content');
            
            // Nettoyer le contenu
            $content = preg_replace('/```json\s*/', '', $content);
            $content = preg_replace('/```\s*/', '', $content);
            $content = trim($content);

            Log::info('OpenAI Chart Response', ['content' => $content]);

            $chartConfig = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('JSON Decode Error for Chart', [
                    'error' => json_last_error_msg(),
                    'content' => $content
                ]);
                return response()->json([
                    'error' => 'Format JSON invalide: ' . json_last_error_msg()
                ], 500);
            }

            // Validation de la structure
            if (!isset($chartConfig['chartType']) || !isset($chartConfig['labels']) || !isset($chartConfig['datasets'])) {
                Log::error('Invalid chart structure', ['chart' => $chartConfig]);
                return response()->json([
                    'error' => 'Structure de graphique invalide'
                ], 500);
            }

            return response()->json([
                'chart' => $chartConfig
            ]);

        } catch (\Exception $e) {
            Log::error('Generate Chart Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }
}