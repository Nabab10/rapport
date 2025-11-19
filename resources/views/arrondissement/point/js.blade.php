<script>
    $(document).ready(function() {
        // Gestion des points statiques - Ajouter une ligne
        let pointStatiqueIndex = 0;
        
        // Initialiser l'index en fonction du nombre de lignes existantes
        const existingRows = $('.point-statique-row').length;
        if (existingRows > 0) {
            pointStatiqueIndex = existingRows - 1;
        }
        
        // Charger les points statiques sauvegardés
        @if(isset($savedSections) && isset($savedSections['points_statique']))
            @php
                $pointsData = $savedSections['points_statique']['points_statique'] ?? null;
                if (is_string($pointsData)) {
                    $pointsData = json_decode($pointsData, true);
                }
            @endphp
            @if(!empty($pointsData) && is_array($pointsData))
                // Supprimer la première ligne par défaut
                $('.point-statique-row').first().remove();
                
                // Ajouter les lignes sauvegardées
                @foreach($pointsData as $index => $point)
                    @if($index === 0)
                        pointStatiqueIndex = 0;
                    @else
                        pointStatiqueIndex++;
                    @endif
                    
                    const template{{ $index }} = `
                        <div class="point-statique-row mb-5 border rounded p-5" data-index="${pointStatiqueIndex}">
                            <div class="row g-5">
                                <div class="col-md-4">
                                    <div class="fv-row">
                                        <label class="form-label fw-bold required">Nom</label>
                                        <input type="text" name="points_statique[${pointStatiqueIndex}][nom]" 
                                            class="form-control form-control-solid" 
                                            placeholder="Ex: Point ${pointStatiqueIndex + 1}" 
                                            value="{{ $point['nom'] ?? '' }}" required />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="fv-row">
                                        <label class="form-label fw-bold required">Latitude</label>
                                        <input type="text" name="points_statique[${pointStatiqueIndex}][latitude]" 
                                            class="form-control form-control-solid" 
                                            placeholder="Ex: 6.4969" 
                                            value="{{ $point['latitude'] ?? '' }}" required />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="fv-row">
                                        <label class="form-label fw-bold required">Longitude</label>
                                        <input type="text" name="points_statique[${pointStatiqueIndex}][longitude]" 
                                            class="form-control form-control-solid" 
                                            placeholder="Ex: 2.6289" 
                                            value="{{ $point['longitude'] ?? '' }}" required />
                                    </div>
                                </div>
                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="button" class="btn btn-icon btn-danger btn-sm remove-point-statique" title="Supprimer cette ligne">
                                        <span class="svg-icon svg-icon-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path opacity="0.3" d="M6 19.7C5.7 19.7 5.5 19.6 5.3 19.4C5.1 19.2 5 19 5 18.7V6H4V4H9V3H15V4H20V6H19V18.8C19 19.1 18.9 19.3 18.7 19.5C18.5 19.7 18.3 19.8 18 19.8H6V19.7ZM17 6H7V18H17V6Z" fill="black"/>
                                                <path d="M9.79289 9.79289C10.1834 9.40237 10.8166 9.40237 11.2071 9.79289L12 10.5858L12.7929 9.79289C13.1834 9.40237 13.8166 9.40237 14.2071 9.79289C14.5976 10.1834 14.5976 10.8166 14.2071 11.2071L13.4142 12L14.2071 12.7929C14.5976 13.1834 14.5976 13.8166 14.2071 14.2071C13.8207 14.5935 13.192 14.5935 12.8056 14.2071L12 13.4142L11.1944 14.2071C10.808 14.5935 10.1793 14.5935 9.79289 14.2071C9.40237 13.8166 9.40237 13.1834 9.79289 12.7929L10.5858 12L9.79289 11.2071C9.40237 10.8166 9.40237 10.1834 9.79289 9.79289Z" fill="black"/>
                                            </svg>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    $('#points-statique-container').append(template{{ $index }});
                @endforeach
                
                // Mettre à jour l'index pour les prochaines lignes
                pointStatiqueIndex = {{ count($pointsData) - 1 }};
                $('#badge_points_statique').show();
            @endif
        @endif
        
        // Fonction pour vérifier si un nom existe déjà
        function nomExisteDeja(nom) {
            let existe = false;
            $('.point-statique-row').each(function() {
                const nomExistant = $(this).find('input[name*="[nom]"]').val().trim().toLowerCase();
                if (nomExistant === nom.trim().toLowerCase() && nomExistant !== '') {
                    existe = true;
                    return false; // Sortir de la boucle
                }
            });
            return existe;
        }

        // Fonction pour valider les champs d'une ligne
        function validerLigne($row) {
            const nom = $row.find('input[name*="[nom]"]').val().trim();
            const latitude = $row.find('input[name*="[latitude]"]').val().trim();
            const longitude = $row.find('input[name*="[longitude]"]').val().trim();
            
            // Vérifier que tous les champs sont remplis
            if (!nom || !latitude || !longitude) {
                return {
                    valide: false,
                    message: 'Veuillez remplir tous les champs (Nom, Latitude, Longitude)'
                };
            }
            
            // Vérifier que le nom n'existe pas déjà
            const autresLignes = $('.point-statique-row').not($row);
            let nomExiste = false;
            autresLignes.each(function() {
                const nomExistant = $(this).find('input[name*="[nom]"]').val().trim().toLowerCase();
                if (nomExistant === nom.toLowerCase() && nomExistant !== '') {
                    nomExiste = true;
                    return false;
                }
            });
            
            if (nomExiste) {
                return {
                    valide: false,
                    message: 'Ce nom existe déjà. Veuillez choisir un nom différent.'
                };
            }
            
            return { valide: true };
        }

        // Fonction pour ajouter une nouvelle ligne
        $(document).on('click', '#btn-add-point-statique', function(e) {
            e.preventDefault();
            
            // Vérifier que toutes les lignes existantes sont valides avant d'ajouter une nouvelle
            let toutesValides = true;
            let messageErreur = '';
            
            $('.point-statique-row').each(function() {
                const validation = validerLigne($(this));
                if (!validation.valide) {
                    toutesValides = false;
                    messageErreur = validation.message;
                    return false; // Sortir de la boucle
                }
            });
            
            if (!toutesValides) {
                Toastify({
                    text: messageErreur,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#ef4444"
                }).showToast();
                return;
            }
            
            pointStatiqueIndex++;
            const template = `
                <div class="point-statique-row mb-5 border rounded p-5" data-index="${pointStatiqueIndex}">
                    <div class="row g-5">
                        <div class="col-md-4">
                            <div class="fv-row">
                                <label class="form-label fw-bold required">Nom</label>
                                <input type="text" name="points_statique[${pointStatiqueIndex}][nom]" 
                                    class="form-control form-control-solid" 
                                    placeholder="Ex: Point ${pointStatiqueIndex + 1}" required />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fv-row">
                                <label class="form-label fw-bold required">Latitude</label>
                                <input type="text" name="points_statique[${pointStatiqueIndex}][latitude]" 
                                    class="form-control form-control-solid" 
                                    placeholder="Ex: 6.4969" required />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="fv-row">
                                <label class="form-label fw-bold required">Longitude</label>
                                <input type="text" name="points_statique[${pointStatiqueIndex}][longitude]" 
                                    class="form-control form-control-solid" 
                                    placeholder="Ex: 2.6289" required />
                            </div>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-icon btn-danger btn-sm remove-point-statique" title="Supprimer cette ligne">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M6 19.7C5.7 19.7 5.5 19.6 5.3 19.4C5.1 19.2 5 19 5 18.7V6H4V4H9V3H15V4H20V6H19V18.8C19 19.1 18.9 19.3 18.7 19.5C18.5 19.7 18.3 19.8 18 19.8H6V19.7ZM17 6H7V18H17V6Z" fill="black"/>
                                        <path d="M9.79289 9.79289C10.1834 9.40237 10.8166 9.40237 11.2071 9.79289L12 10.5858L12.7929 9.79289C13.1834 9.40237 13.8166 9.40237 14.2071 9.79289C14.5976 10.1834 14.5976 10.8166 14.2071 11.2071L13.4142 12L14.2071 12.7929C14.5976 13.1834 14.5976 13.8166 14.2071 14.2071C13.8207 14.5935 13.192 14.5935 12.8056 14.2071L12 13.4142L11.1944 14.2071C10.808 14.5935 10.1793 14.5935 9.79289 14.2071C9.40237 13.8166 9.40237 13.1834 9.79289 12.7929L10.5858 12L9.79289 11.2071C9.40237 10.8166 9.40237 10.1834 9.79289 9.79289Z" fill="black"/>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            $('#points-statique-container').append(template);
            
            // Ajouter une validation en temps réel sur les champs
            const $newRow = $('.point-statique-row').last();
            $newRow.find('input').on('blur', function() {
                const validation = validerLigne($newRow);
                if (!validation.valide) {
                    $(this).addClass('is-invalid');
                    // Afficher un message d'erreur sous le champ
                    if ($(this).closest('.fv-row').find('.invalid-feedback').length === 0) {
                        $(this).closest('.fv-row').append(`<div class="invalid-feedback">${validation.message}</div>`);
                    }
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).closest('.fv-row').find('.invalid-feedback').remove();
                }
            });
        });
        
        // Validation en temps réel pour les lignes existantes
        $(document).on('blur', '.point-statique-row input', function() {
            const $row = $(this).closest('.point-statique-row');
            const validation = validerLigne($row);
            
            if (!validation.valide) {
                $(this).addClass('is-invalid');
                if ($(this).closest('.fv-row').find('.invalid-feedback').length === 0) {
                    $(this).closest('.fv-row').append(`<div class="invalid-feedback">${validation.message}</div>`);
                }
            } else {
                $(this).removeClass('is-invalid');
                $(this).closest('.fv-row').find('.invalid-feedback').remove();
            }
        });
        
        // Supprimer une ligne de point statique
        $(document).on('click', '.remove-point-statique', function() {
            const $row = $(this).closest('.point-statique-row');
            const rowCount = $('.point-statique-row').length;
            
            if (rowCount > 1) {
                $row.fadeOut(300, function() {
                    $(this).remove();
                });
            } else {
                Toastify({
                    text: "Vous devez garder au moins un point statique",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#ef4444"
                }).showToast();
            }
        });
    });
</script>