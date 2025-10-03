<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Générateur de Graphiques IA</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #1c285d 0%, #33184d 100%);
            min-height: 100vh;
            padding: 40px 0;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            border: none;
            margin-bottom: 30px;
        }

        .card-body {
            padding: 30px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-outline-secondary {
            border: 2px solid #6c757d;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-outline-secondary:hover {
            transform: translateY(-2px);
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        .chart-title {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }

        #chart-container {
            display: none;
        }

        #chart-container.show {
            display: block;
        }

        .loading-container {
            display: none;
            text-align: center;
            padding: 40px 0;
        }

        .loading-container.show {
            display: block;
        }

        .chart-wrapper {
            position: relative;
            height: 400px;
            margin-bottom: 20px;
        }

        .example-btn {
            margin: 5px;
            font-size: 0.9rem;
        }

        .examples-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .examples-section h6 {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="bi bi-graph-up-arrow"></i> Générateur de Graphiques IA</h1>
            <p>Créez des graphiques interactifs en décrivant vos besoins</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="description" class="form-label">Décrivez le graphique que vous souhaitez</label>
                            <textarea 
                                class="form-control" 
                                id="description" 
                                rows="3"
                                placeholder="Ex: graphique en barres montrant les ventes mensuelles de janvier à juin, graphique circulaire des parts de marché, courbe d'évolution des températures..."
                            ></textarea>
                        </div>
                        <button class="btn btn-primary w-100" onclick="generateChart()">
                            <i class="bi bi-stars"></i> Générer le graphique
                        </button>
                        
                        <div class="examples-section">
                            <h6><i class="bi bi-lightbulb"></i> Exemples rapides :</h6>
                            <button class="btn btn-outline-secondary btn-sm example-btn" onclick="useExample('graphique en barres des ventes trimestrielles avec 4 trimestres')">
                                📊 Ventes trimestrielles
                            </button>
                            <button class="btn btn-outline-secondary btn-sm example-btn" onclick="useExample('graphique circulaire montrant la répartition des dépenses : logement 40%, alimentation 25%, transport 20%, loisirs 15%')">
                                🥧 Répartition dépenses
                            </button>
                            <button class="btn btn-outline-secondary btn-sm example-btn" onclick="useExample('courbe d\'évolution du nombre d\'utilisateurs de janvier à décembre')">
                                📈 Croissance utilisateurs
                            </button>
                            <button class="btn btn-outline-secondary btn-sm example-btn" onclick="useExample('graphique radar comparant 5 compétences : communication, leadership, technique, créativité, gestion')">
                                🎯 Compétences radar
                            </button>
                        </div>
                        
                        <div id="error-message" class="alert alert-danger mt-3" style="display: none;"></div>
                        
                        <div class="loading-container" id="loading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                            <p class="mt-3 text-muted">Génération du graphique en cours...</p>
                        </div>
                    </div>
                </div>

                <div class="card" id="chart-container">
                    <div class="card-body">
                        <h2 class="chart-title" id="chart-title">
                            <i class="bi bi-bar-chart"></i> Votre Graphique
                        </h2>
                        <div class="chart-wrapper">
                            <canvas id="myChart"></canvas>
                        </div>
                        <div class="text-center mt-3">
                            <button class="btn btn-outline-secondary" onclick="downloadChart()">
                                <i class="bi bi-download"></i> Télécharger le graphique
                            </button>
                            <button class="btn btn-outline-secondary" onclick="regenerateChart()">
                                <i class="bi bi-arrow-clockwise"></i> Régénérer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    
    <script>
        let currentChart = null;
        

        // Déclenchement via Entrée depuis le champ de description
        document.addEventListener("DOMContentLoaded", () => {
            const descInput = document.getElementById("description");
            if (descInput) {
                descInput.addEventListener("keydown", (e) => {
                    if (e.key === "Enter" && !e.shiftKey) {
                        e.preventDefault();
                        const generateBtn = document.querySelector(".btn-primary");
                        if (generateBtn && !generateBtn.disabled) {
                            generateChart();
                        }
                    }
                });
            }
        });

        function useExample(text) {
            document.getElementById('description').value = text;
        }

        async function generateChart() {
            const description = document.getElementById("description").value.trim();
            const loading = document.getElementById("loading");
            const errorDiv = document.getElementById("error-message");
            const chartContainer = document.getElementById("chart-container");
            const generateBtn = document.querySelector(".btn-primary");

            if (!description) {
                showError("Veuillez décrire le graphique que vous souhaitez créer");
                return;
            }

            // Reset
            errorDiv.style.display = "none";
            chartContainer.classList.remove("show");
            loading.classList.add("show");
            generateBtn.disabled = true;

            try {
                const res = await fetch("/generate-chart", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ description })
                });

                const data = await res.json();

                if (!res.ok) {
                    throw new Error(data.error || "Erreur lors de la génération");
                }

                if (!data.chart || !data.chart.chartType) {
                    throw new Error("Configuration de graphique invalide");
                }

                renderChart(data.chart);
                chartContainer.classList.add("show");

            } catch (error) {
                showError("Erreur : " + error.message);
            } finally {
                loading.classList.remove("show");
                generateBtn.disabled = false;
            }
        }

        function renderChart(config) {
            // Détruire le graphique existant s'il existe
            if (currentChart) {
                currentChart.destroy();
            }

            // Mettre à jour le titre
            const titleElement = document.getElementById("chart-title");
            titleElement.innerHTML = `<i class="bi bi-bar-chart"></i> ${config.title || 'Votre Graphique'}`;

            // Créer le nouveau graphique
            const ctx = document.getElementById('myChart').getContext('2d');
            
            const chartConfig = {
                type: config.chartType,
                data: {
                    labels: config.labels,
                    datasets: config.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    size: 12,
                                    family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                                },
                                padding: 15
                            }
                        },
                        title: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            titleFont: {
                                size: 14
                            },
                            bodyFont: {
                                size: 13
                            }
                        }
                    },
                    ...config.options
                }
            };

            // Options spécifiques pour les graphiques linéaires et en barres
            if (config.chartType === 'line' || config.chartType === 'bar') {
                chartConfig.options.scales = {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                };
            }

            currentChart = new Chart(ctx, chartConfig);
        }

        function downloadChart() {
            if (!currentChart) return;
            
            const link = document.createElement('a');
            link.download = 'graphique.png';
            link.href = currentChart.toBase64Image();
            link.click();
        }

        function regenerateChart() {
            generateChart();
        }

        function showError(message) {
            const errorDiv = document.getElementById("error-message");
            errorDiv.textContent = message;
            errorDiv.style.display = "block";
            
            setTimeout(() => {
                errorDiv.style.display = "none";
            }, 5000);
        }
    </script>
</body>
</html>