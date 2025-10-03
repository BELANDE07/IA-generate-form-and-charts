<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Générateur de Formulaire IA</title>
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

        .btn-success {
            background: #10b981;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-success:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-label .required {
            color: #dc3545;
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

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        .form-title {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }

        #form-container {
            display: none;
        }

        #form-container.show {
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

        .draggable-field {
            position: relative;
            padding: 10px;
            border: 2px solid transparent;
            transition: all 0.3s;
            cursor: move;
            pointer-events: auto;
        }

        .draggable-field.dragging {
            opacity: 0.5;
            border: 2px dashed #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        .draggable-field:hover {
            border: 2px solid #764ba2;
        }

        .drag-placeholder {
            border: 2px dashed #ccc;
            background: rgba(0, 0, 0, 0.05);
            min-height: 50px;
            margin-bottom: 10px;
        }

        /* Désactiver pointer-events pour les enfants pour éviter les interférences */
        .draggable-field * {
            pointer-events: none;
        }

        /* Réactiver l'interaction pour l'édition inline du libellé */
        .editable-label {
            pointer-events: auto;
            cursor: text;
        }

        .editable-label:focus {
            outline: 2px dashed #667eea;
            outline-offset: 2px;
            background: rgba(102, 126, 234, 0.06);
            border-radius: 4px;
        }

         /* Actions par champ (options / suppression) */
         .field-actions {
             position: absolute;
             top: 6px;
             right: 10px;
             display: flex;
             gap: 6px;
             pointer-events: auto;
             z-index: 2;
         }

         .field-actions .btn-sm {
             padding: 2px 6px;
             line-height: 1.2;
         }

         .options-editor {
             background: #f8fafc;
             border: 1px dashed #cbd5e1;
             border-radius: 6px;
             padding: 8px;
             margin-top: 8px;
             pointer-events: auto;
         }

         .option-chip {
             display: inline-flex;
             align-items: center;
             background: #e2e8f0;
             border-radius: 999px;
             padding: 2px 8px;
             margin: 4px 6px 0 0;
             font-size: 0.85rem;
         }

         .option-chip button {
             border: none;
             background: transparent;
             margin-left: 6px;
             cursor: pointer;
         }

         /* Réactiver pointer-events pour les éléments interactifs */
         .field-actions *,
         .options-editor *,
         .form-control,
         .form-select,
         .form-check-input,
         .form-check-label {
             pointer-events: auto;
         }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="bi bi-robot"></i> Générateur de Formulaire IA</h1>
            <p>Créez des formulaires intelligents en quelques secondes</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="topic" class="form-label">Décrivez votre formulaire</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="topic" 
                                placeholder="Ex: formulaire enquête santé avec 10 champs deux par ligne..." 
                            />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Disposition des champs</label>
                            <div class="d-flex gap-3 align-items-center flex-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="layout" id="layout_auto" value="auto" checked>
                                    <label class="form-check-label" for="layout_auto">Auto</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="layout" id="layout_1" value="1">
                                    <label class="form-check-label" for="layout_1">1 par ligne</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="layout" id="layout_2" value="2">
                                    <label class="form-check-label" for="layout_2">2 par ligne</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="layout" id="layout_3" value="3">
                                    <label class="form-check-label" for="layout_3">3 par ligne</label>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary w-100" onclick="generateForm()">
                            <i class="bi bi-magic"></i> Générer le formulaire
                        </button>
                        
                        <div id="error-message" class="alert alert-danger mt-3" style="display: none;"></div>
                        
                        <div class="loading-container" id="loading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                            <p class="mt-3 text-muted">Génération en cours...</p>
                        </div>
                    </div>
                </div>

                <div class="card" id="form-container">
                    <div class="card-body">
                        <h2 class="form-title"><i class="bi bi-file-text"></i> Votre Formulaire</h2>
                        <div id="generated-form">
                            <!-- Le formulaire sera généré ici -->
                        </div>
                        <div id="success-message" class="alert alert-success mt-3" style="display: none;">
                            <i class="bi bi-check-circle"></i> Formulaire enregistré avec succès !
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let formFields = [];
        let editingOptionsIndex = null;

        // Déclenchement via Entrée depuis le champ de description
        document.addEventListener("DOMContentLoaded", () => {
            const topicInput = document.getElementById("topic");
            if (topicInput) {
                topicInput.addEventListener("keydown", (e) => {
                    if (e.key === "Enter") {
                        e.preventDefault();
                        const generateBtn = document.querySelector(".btn-primary");
                        if (generateBtn && !generateBtn.disabled) {
                            generateForm();
                        }
                    }
                });
            }
        });

        async function generateForm() {
            const topic = document.getElementById("topic").value.trim();
            const layoutChoice = document.querySelector('input[name="layout"]:checked')?.value || 'auto';
            const loading = document.getElementById("loading");
            const errorDiv = document.getElementById("error-message");
            const formContainer = document.getElementById("form-container");
            const generateBtn = document.querySelector(".btn-primary");

            if (!topic) {
                showError("Veuillez décrire le formulaire que vous souhaitez créer");
                return;
            }

            // Reset
            errorDiv.style.display = "none";
            formContainer.classList.remove("show");
            loading.classList.add("show");
            generateBtn.disabled = true;

            try {
                const res = await fetch("/generate-form", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ topic })
                });

                const data = await res.json();

                if (!res.ok) {
                    throw new Error(data.error || "Erreur lors de la génération");
                }

                if (!data.form || !data.form.fields || !Array.isArray(data.form.fields) || data.form.fields.length === 0) {
                    throw new Error("Aucun champ généré ou structure de formulaire invalide");
                }

                // Valider les champs
                const forceFull = layoutChoice === 'auto' ? shouldUseFullWidth(topic) : (layoutChoice === '1');
                const forceHalf = layoutChoice === '2';
                const forceThird = layoutChoice === '3';
                const usedNames = new Set();
                formFields = data.form.fields.map((field, index) => {
                    const normalizedType = [
                        "text","email","number","tel","date","textarea","select","checkbox",
                        "password","url","time","datetime-local","month","week","color","range","file","radio"
                    ].includes(field.type) ? field.type : "text";
                    const providedWidth = ["full", "half", "third"].includes(field.width) ? field.width : "half";
                    let finalWidth = providedWidth;
                    if (normalizedType === 'textarea') {
                        finalWidth = 'full';
                    } else if (forceFull) {
                        finalWidth = 'full';
                    } else if (forceHalf) {
                        finalWidth = 'half';
                    } else if (forceThird) {
                        finalWidth = 'third';
                    }
                    const labelValue = field.label || `Champ ${index + 1}`;
                    let candidateName = (field.name && typeof field.name === 'string' && field.name.trim()) ? field.name.trim() : slugifyLabelToName(labelValue);
                    candidateName = ensureUniqueName(candidateName, usedNames);
                    usedNames.add(candidateName);
                    return {
                        label: labelValue,
                        type: normalizedType,
                        name: candidateName,
                        required: !!field.required,
                        width: finalWidth,
                        options: field.options && Array.isArray(field.options) ? field.options : undefined,
                        placeholder: field.placeholder || ""
                    };
                });

                renderForm();
                formContainer.classList.add("show");

            } catch (error) {
                console.error("Erreur dans generateForm:", error);
                showError("Erreur : " + error.message);
            } finally {
                loading.classList.remove("show");
                generateBtn.disabled = false;
            }
        }

        function shouldUseFullWidth(text) {
            const t = (text || "").toLowerCase();
            // Expressions courantes: "un/une/chaque champ par ligne", "plein(e) largeur", "1 champ par ligne"
            const patterns = [
                /\b(chaque|un|une|1)\s+champ\s+par\s+ligne\b/,
                /\bpar\s+ligne\b.*\bchamp\b/,
                /\bplein(e)?\s+largeur\b/,
                /\bune?\s+ligne\b.*\b(par|pour)\b.*\bchamp\b/,
            ];
            return patterns.some((re) => re.test(t));
        }

        function renderForm() {
            const container = document.getElementById("generated-form");
            container.innerHTML = "";

            let currentRow = null;
            let fieldsInCurrentRow = 0;
            let lastColRef = null; // référence à la dernière colonne insérée

            formFields.forEach((field, index) => {
                // Déterminer la largeur : "full" = col-12, "half" = col-md-6, "third" = col-md-4
                const width = field.width || "half";
                const colClass = width === "full" ? "col-12" : width === "half" ? "col-md-6" : "col-md-4";

                // Créer une nouvelle ligne si nécessaire
                const maxFieldsPerRow = width === "full" ? 1 : width === "half" ? 2 : 3;
                const needNewRow = (!currentRow || width === "full" || fieldsInCurrentRow >= maxFieldsPerRow);
                if (needNewRow) {
                    // Si on s'apprête à placer un champ pleine largeur et que la ligne courante
                    // n'a qu'un seul élément (ex: 2/ligne) → étendre cet élément en col-12 pour éviter le vide
                    if (currentRow && width === "full" && fieldsInCurrentRow === 1 && lastColRef) {
                        lastColRef.className = `col-12 draggable-field`;
                    }
                    currentRow = document.createElement("div");
                    currentRow.className = "row mb-3";
                    container.appendChild(currentRow);
                    fieldsInCurrentRow = 0;
                }

                // Créer la colonne
                const col = document.createElement("div");
                col.className = `${colClass} draggable-field`;
                col.dataset.index = index;
                col.draggable = true;

                // Ajouter les gestionnaires d'événements drag and drop
                col.addEventListener("dragstart", handleDragStart);
                col.addEventListener("dragover", handleDragOver);
                col.addEventListener("dragenter", handleDragEnter);
                col.addEventListener("dragleave", handleDragLeave);
                col.addEventListener("drop", handleDrop);
                col.addEventListener("dragend", handleDragEnd);

                // Créer le groupe de formulaire
                const formGroup = document.createElement("div");
                formGroup.className = field.type === "checkbox" ? "form-check" : "mb-3";

                // Créer le label
                const label = document.createElement("label");
                label.className = field.type === "checkbox" ? "form-check-label" : "form-label";
                const labelText = document.createElement("span");
                labelText.className = "editable-label";
                labelText.textContent = field.label;
                labelText.setAttribute("contenteditable", "true");
                labelText.addEventListener("focus", (e) => {
                    // Mémoriser la valeur initiale pour une éventuelle annulation
                    e.target.dataset.original = e.target.textContent;
                    // Désactiver temporairement le drag sur la colonne pendant l'édition
                    const col = e.target.closest('.draggable-field');
                    if (col) col.draggable = false;
                });
                labelText.addEventListener("keydown", (e) => {
                    if (e.key === "Enter") {
                        e.preventDefault();
                        e.stopPropagation();
                        saveInlineLabel(index, e.target);
                        e.target.blur();
                    } else if (e.key === "Escape") {
                        e.preventDefault();
                        e.stopPropagation();
                        cancelInlineLabel(e.target);
                        e.target.blur();
                    }
                });
                labelText.addEventListener("blur", (e) => {
                    saveInlineLabel(index, e.target);
                    // Réactiver le drag après l'édition
                    const col = e.target.closest('.draggable-field');
                    if (col) col.draggable = true;
                });
                // Empêcher le clic sur le label de focaliser l'input
                labelText.addEventListener("mousedown", (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                });
                labelText.addEventListener("click", (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    // Mettre le focus explicitement sur le span editable
                    const selection = window.getSelection();
                    const range = document.createRange();
                    range.selectNodeContents(e.target);
                    selection.removeAllRanges();
                    selection.addRange(range);
                });
                label.appendChild(labelText);
                
                if (field.required && field.type !== "checkbox") {
                    const span = document.createElement("span");
                    span.className = "required";
                    span.textContent = " *";
                    label.appendChild(span);
                }

                // Créer l'input (sans attribut required pour éviter la validation)
                let input;
                if (field.type === "textarea") {
                    input = document.createElement("textarea");
                    input.className = "form-control";
                    input.rows = 4;
                } else if (field.type === "select") {
                    input = document.createElement("select");
                    input.className = "form-select";
                    
                    // Option par défaut
                    const defaultOption = document.createElement("option");
                    defaultOption.value = "";
                    defaultOption.textContent = "Sélectionnez...";
                    input.appendChild(defaultOption);
                    
                    if (field.options && Array.isArray(field.options)) {
                        field.options.forEach(opt => {
                            const option = document.createElement("option");
                            option.value = opt;
                            option.textContent = opt;
                            input.appendChild(option);
                        });
                    }
                } else if (field.type === "radio") {
                    input = document.createElement("div");
                    const options = (field.options && Array.isArray(field.options) && field.options.length) ? field.options : ["Option 1", "Option 2"]; 
                    options.forEach((opt, i) => {
                        const radioWrap = document.createElement("div");
                        radioWrap.className = "form-check";
                        const radio = document.createElement("input");
                        radio.type = "radio";
                        radio.className = "form-check-input";
                        radio.name = field.name;
                        radio.id = `${field.name}_${i}`;
                        radio.value = opt;
                        const rlabel = document.createElement("label");
                        rlabel.className = "form-check-label";
                        rlabel.htmlFor = radio.id;
                        rlabel.textContent = opt;
                        radioWrap.appendChild(radio);
                        radioWrap.appendChild(rlabel);
                        input.appendChild(radioWrap);
                    });
                } else if (field.type === "checkbox") {
                    if (field.options && Array.isArray(field.options) && field.options.length) {
                        input = document.createElement("div");
                        field.options.forEach((opt, i) => {
                            const wrap = document.createElement("div");
                            wrap.className = "form-check";
                            const cb = document.createElement("input");
                            cb.type = "checkbox";
                            cb.className = "form-check-input";
                            cb.name = `${field.name}[]`;
                            cb.id = `${field.name}_${i}`;
                            cb.value = opt;
                            const clabel = document.createElement("label");
                            clabel.className = "form-check-label";
                            clabel.htmlFor = cb.id;
                            clabel.textContent = opt;
                            wrap.appendChild(cb);
                            wrap.appendChild(clabel);
                            input.appendChild(wrap);
                        });
                    } else {
                        input = document.createElement("input");
                        input.type = "checkbox";
                        input.className = "form-check-input";
                    }
                } else {
                    input = document.createElement("input");
                    input.type = field.type || "text";
                    input.className = "form-control";
                }

                // Affecter name/id sans required
                if (input.tagName !== 'DIV') {
                    input.name = field.name;
                    input.id = field.name;
                }
                
                // Supprimer l'attribut required pour éviter la validation
                input.removeAttribute("required");

                // Actions par champ: options + suppression
                const actions = document.createElement('div');
                actions.className = 'field-actions';
                const deleteBtn = document.createElement('button');
                deleteBtn.type = 'button';
                deleteBtn.className = 'btn btn-danger btn-sm';
                deleteBtn.innerHTML = '<i class="bi bi-trash"></i>';
                deleteBtn.title = 'Supprimer le champ';
                deleteBtn.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    if (col) col.draggable = false;
                });
                deleteBtn.addEventListener('mouseup', () => { if (col) col.draggable = true; });
                deleteBtn.addEventListener('mouseleave', () => { if (col) col.draggable = true; });
                deleteBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    formFields.splice(index, 1);
                    if (editingOptionsIndex === index) editingOptionsIndex = null;
                    renderForm();
                });
                actions.appendChild(deleteBtn);

                // Ajouter le bouton options uniquement pour les champs supportant des options
                if (["select", "radio", "checkbox"].includes(field.type)) {
                    const optionsBtn = document.createElement('button');
                    optionsBtn.type = 'button';
                    optionsBtn.className = 'btn btn-light btn-sm';
                    optionsBtn.innerHTML = '<i class="bi bi-sliders"></i>';
                    optionsBtn.title = 'Configurer les options';
                    optionsBtn.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        if (col) col.draggable = false;
                    });
                    optionsBtn.addEventListener('mouseup', () => { if (col) col.draggable = true; });
                    optionsBtn.addEventListener('mouseleave', () => { if (col) col.draggable = true; });
                    optionsBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        editingOptionsIndex = (editingOptionsIndex === index ? null : index);
                        renderForm();
                    });
                    actions.appendChild(optionsBtn);
                }

                // Assembler selon le type
                if (field.type === "checkbox") {
                    formGroup.appendChild(input);
                    label.htmlFor = field.name;
                    formGroup.appendChild(label);
                } else {
                    label.htmlFor = field.name;
                    formGroup.appendChild(label);
                    formGroup.appendChild(actions);
                    formGroup.appendChild(input);
                }

                // Rendu de l'éditeur d'options si applicable (select, radio, checkbox)
                if (editingOptionsIndex === index && ["select", "radio", "checkbox"].includes(field.type)) {
                    const editor = document.createElement('div');
                    editor.className = 'options-editor';
                    const chips = document.createElement('div');
                    (field.options || []).forEach((opt, i) => {
                        const chip = document.createElement('span');
                        chip.className = 'option-chip';
                        chip.textContent = opt;
                        const x = document.createElement('button');
                        x.innerHTML = '&times;';
                        x.addEventListener('click', (e) => {
                            e.preventDefault();
                            formFields[index].options = (formFields[index].options || []).filter((_, idx) => idx !== i);
                            renderForm();
                        });
                        chip.appendChild(x);
                        chips.appendChild(chip);
                    });
                    const addWrap = document.createElement('div');
                    addWrap.className = 'mt-2 d-flex gap-2';
                    const addInput = document.createElement('input');
                    addInput.type = 'text';
                    addInput.className = 'form-control';
                    addInput.placeholder = 'Nouvelle option';
                    const addBtn = document.createElement('button');
                    addBtn.type = 'button';
                    addBtn.className = 'btn btn-primary';
                    addBtn.textContent = 'Ajouter';
                    addBtn.addEventListener('click', () => {
                        const val = addInput.value.trim();
                        if (!val) return;
                        if (!Array.isArray(formFields[index].options)) formFields[index].options = [];
                        formFields[index].options.push(val);
                        addInput.value = '';
                        renderForm();
                    });
                    addWrap.appendChild(addInput);
                    addWrap.appendChild(addBtn);
                    editor.appendChild(chips);
                    editor.appendChild(addWrap);
                    formGroup.appendChild(editor);
                }

                col.appendChild(formGroup);
                currentRow.appendChild(col);
                lastColRef = col;

                fieldsInCurrentRow++;
            });

            // Étendre la dernière ligne incomplète si un seul champ
            if (currentRow && fieldsInCurrentRow === 1 && lastColRef) {
                lastColRef.className = `col-12 draggable-field`;
            }

            // Bouton d'enregistrement
            const saveRow = document.createElement("div");
            saveRow.className = "row mt-4";
            saveRow.innerHTML = `
                <div class="col-12">
                    <button type="button" class="btn btn-success w-100" onclick="saveForm()">
                        <i class="bi bi-save"></i> Enregistrer le formulaire
                    </button>
                </div>
            `;
            container.appendChild(saveRow);
        }

        function saveInlineLabel(index, el) {
            const newValue = (el.textContent || "").trim();
            if (!newValue) {
                showError("Le libellé ne peut pas être vide.");
                // Revenir à l'original
                cancelInlineLabel(el);
                return;
            }
            if (formFields[index] && formFields[index].label !== newValue) {
                // Mettre à jour label et recalculer le name à partir du label
                formFields[index].label = newValue;
                const used = new Set(formFields.map((f, i) => i === index ? null : f.name).filter(Boolean));
                const base = slugifyLabelToName(newValue);
                const unique = ensureUniqueName(base, used);
                formFields[index].name = unique;
            }
            // Garder la valeur propre dans le DOM
            el.textContent = newValue;
            // Re-rendre pour synchroniser ids/for
            renderForm();
        }

        function cancelInlineLabel(el) {
            const original = el.dataset.original ?? "";
            el.textContent = original;
        }

        function slugifyLabelToName(text) {
            const t = (text || "")
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '') // enlever accents
                .toLowerCase()
                .replace(/[^a-z0-9\s_-]/g, '') // garder lettres/chiffres/espaces/_-
                .trim()
                .replace(/[\s-]+/g, '_'); // espaces et tirets -> underscore
            return t || 'champ';
        }

        function ensureUniqueName(base, usedSet) {
            let name = base;
            let suffix = 1;
            while (usedSet.has(name)) {
                name = `${base}_${suffix++}`;
            }
            return name;
        }

        let draggedIndex = null;

        function handleDragStart(e) {
            draggedIndex = parseInt(e.target.dataset.index);
            if (isNaN(draggedIndex)) {
                console.warn("Drag start: index non valide", e.target.dataset.index);
                return;
            }
            e.target.classList.add("dragging");
            e.dataTransfer.effectAllowed = "move";
            console.log("Drag started on index:", draggedIndex);
        }

        function handleDragOver(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = "move";
            console.log("Drag over");
        }

        function handleDragEnter(e) {
            const target = e.target.closest(".draggable-field");
            if (target) {
                target.classList.add("drag-over");
                console.log("Drag enter on index:", target.dataset.index);
            }
        }

        function handleDragLeave(e) {
            const target = e.target.closest(".draggable-field");
            if (target) {
                target.classList.remove("drag-over");
                console.log("Drag leave on index:", target.dataset.index);
            }
        }

        function handleDrop(e) {
            e.preventDefault();
            const target = e.target.closest(".draggable-field");
            if (!target) {
                console.warn("Drop: cible non valide", e.target);
                return;
            }

            const dropIndex = parseInt(target.dataset.index);
            if (isNaN(dropIndex) || draggedIndex === dropIndex) {
                console.warn("Drop: index non valide ou même index", dropIndex, draggedIndex);
                return;
            }

            // Vérifier la compatibilité des largeurs
            const draggedFieldObj = formFields[draggedIndex];
            const dropField = formFields[dropIndex];
            if (draggedFieldObj.width !== dropField.width && draggedFieldObj.width === "full") {
                showError("Impossible de déplacer un champ pleine largeur dans une ligne partagée.");
                console.warn("Drop bloqué: champ pleine largeur dans ligne partagée");
                return;
            }

            // Réorganiser les champs
            const [draggedField] = formFields.splice(draggedIndex, 1);
            formFields.splice(dropIndex, 0, draggedField);
            console.log("Dropped: moved field from index", draggedIndex, "to", dropIndex);

            // Re-rendre le formulaire
            renderForm();
        }

        function handleDragEnd(e) {
            e.target.classList.remove("dragging");
            document.querySelectorAll(".draggable-field").forEach(field => {
                field.classList.remove("drag-over");
            });
            console.log("Drag ended");
        }

        function saveForm() {
            // Préparer la structure du formulaire avec les modifications
            const formStructure = {
                fields: formFields.map(field => ({
                    label: field.label,
                    type: field.type,
                    name: field.name,
                    required: field.required,
                    width: field.width,
                    options: field.options || undefined,
                    placeholder: field.placeholder || undefined
                }))
            };

            // Convertir en HTML pour enregistrer la disposition complète
            const formHtml = generateFormHtml(formStructure);

            // Simuler un enregistrement (remplacez par une requête API si nécessaire)
            saveFormToServer(formHtml);

            const successDiv = document.getElementById("success-message");
            successDiv.style.display = "block";
            
            setTimeout(() => {
                successDiv.style.display = "none";
            }, 3000);
        }

        function generateFormHtml(formStructure) {
            let html = '<form id="saved-form">\n';
            let currentRow = null;
            let fieldsInCurrentRow = 0;

            formStructure.fields.forEach(field => {
                const width = field.width || "half";
                const colClass = width === "full" ? "col-12" : width === "half" ? "col-md-6" : "col-md-4";
                const maxFieldsPerRow = width === "full" ? 1 : width === "half" ? 2 : 3;
                const needNewRow = (!currentRow || width === "full" || fieldsInCurrentRow >= maxFieldsPerRow);

                if (needNewRow) {
                    if (currentRow) html += '</div>\n';
                    html += '<div class="row mb-3">\n';
                    fieldsInCurrentRow = 0;
                }

                html += `    <div class="${colClass}">\n`;
                html += `        <label class="form-label">${field.label}${field.required ? ' <span class="required"> *</span>' : ''}</label>\n`;

                if (field.type === "textarea") {
                    html += `        <textarea class="form-control" name="${field.name}"></textarea>\n`;
                } else if (field.type === "select") {
                    html += `        <select class="form-select" name="${field.name}">\n`;
                    html += `            <option value="">Sélectionnez...</option>\n`;
                    if (field.options) {
                        field.options.forEach(opt => {
                            html += `            <option value="${opt}">${opt}</option>\n`;
                        });
                    }
                    html += `        </select>\n`;
                } else if (field.type === "radio") {
                    if (field.options) {
                        field.options.forEach((opt, i) => {
                            html += `        <div class="form-check">\n`;
                            html += `            <input type="radio" class="form-check-input" name="${field.name}" id="${field.name}_${i}" value="${opt}">\n`;
                            html += `            <label class="form-check-label" for="${field.name}_${i}">${opt}</label>\n`;
                            html += `        </div>\n`;
                        });
                    }
                } else if (field.type === "checkbox") {
                    if (field.options) {
                        field.options.forEach((opt, i) => {
                            html += `        <div class="form-check">\n`;
                            html += `            <input type="checkbox" class="form-check-input" name="${field.name}[]" id="${field.name}_${i}" value="${opt}">\n`;
                            html += `            <label class="form-check-label" for="${field.name}_${i}">${opt}</label>\n`;
                            html += `        </div>\n`;
                        });
                    } else {
                        html += `        <input type="checkbox" class="form-check-input" name="${field.name}">\n`;
                    }
                } else {
                    html += `        <input type="${field.type}" class="form-control" name="${field.name}"${field.placeholder ? ` placeholder="${field.placeholder}"` : ''}>\n`;
                }

                html += `    </div>\n`;
                fieldsInCurrentRow++;
            });

            if (currentRow) html += '</div>\n';
            html += '</form>';

            return html;
        }

        async function saveFormToServer(formHtml) {
            try {
                const res = await fetch('/save-form', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ html: formHtml })
                });
                if (!res.ok) {
                    throw new Error('Échec de l\'enregistrement');
                }
                console.log('Formulaire enregistré avec succès sur le serveur');
            } catch (error) {
                console.error('Erreur lors de l\'enregistrement:', error);
                showError('Erreur lors de l\'enregistrement du formulaire.');
            }
        }

        function showError(message) {
            const errorDiv = document.getElementById("error-message");
            errorDiv.textContent = message;
            errorDiv.style.display = "block";
            setTimeout(() => {
                errorDiv.style.display = "none";
            }, 5000);
            console.error("Erreur affichée:", message);
        }
    </script>
</body>
</html>