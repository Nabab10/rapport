<script>
    $(document).ready(function() {
        // Fonction pour enregistrer une section
        function saveSection(sectionName, buttonId, badgeId) {
            const $button = $(buttonId);
            const $badge = $(badgeId);
            const formData = new FormData();

            // Récupérer tous les champs de la section
            const sectionFields = {
                'infos_generales': ['client', 'arrondissement', 'commune', 'departement', 'pays', 'type_zone', 'date_debut', 'date_fin', 'heure_debut_matine', 'heure_fin_matine', 'heure_debut_soiree', 'heure_fin_soiree', 'objet_campagne', 'operateur_concerne', 'date_mesures', 'tranche_horaire_mesures'],
                'points_statique': ['points_statique'],
                'cartographie': ['cartographie_zone', 'cartographie_zone_points_retenus'],
                'niveaux_champ': ['niveau_champ_2g', 'niveau_champ_3g', 'niveau_champ_4g', 'niveau_champ_4g_800', 'note_niveau_champ_2g', 'note_niveau_champ_3g', 'note_niveau_champ_4g', 'note_niveau_champ_4g_800'],
                'notes_tableaux': ['note_tableau_voix', 'note_tableau_sms', 'note_tableau_http_web_3g', 'note_tableau_ftp_3g', 'note_tableau_http_web_4g', 'note_tableau_ftp_4g']
            };

            formData.append('section', sectionName);
            const csrfToken = $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val();
            formData.append('_token', csrfToken);

            // Traitement spécial pour les points statiques (tableau)
            if (sectionName === 'points_statique') {
                const pointsData = [];
                const noms = [];
                let erreurValidation = '';
                
                $('.point-statique-row').each(function() {
                    const $row = $(this);
                    const nom = $row.find('input[name*="[nom]"]').val().trim();
                    const latitude = $row.find('input[name*="[latitude]"]').val().trim();
                    const longitude = $row.find('input[name*="[longitude]"]').val().trim();
                    
                    // Vérifier que tous les champs sont remplis
                    if (!nom || !latitude || !longitude) {
                        erreurValidation = 'Tous les champs (Nom, Latitude, Longitude) doivent être remplis pour chaque point.';
                        return false; // Sortir de la boucle
                    }
                    
                    // Vérifier les doublons de noms
                    const nomLower = nom.toLowerCase();
                    if (noms.includes(nomLower)) {
                        erreurValidation = 'Le nom "' + nom + '" existe déjà. Veuillez choisir un nom différent.';
                        return false; // Sortir de la boucle
                    }
                    noms.push(nomLower);
                    
                    pointsData.push({
                        nom: nom,
                        latitude: latitude,
                        longitude: longitude
                    });
                });
                
                // Si erreur de validation, afficher le message et arrêter
                if (erreurValidation) {
                    Toastify({
                        text: erreurValidation,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#ef4444"
                    }).showToast();
                    
                    // Masquer le spinner
                    $button.find('.indicator-label').removeClass('d-none');
                    $button.find('.indicator-progress').addClass('d-none');
                    $button.prop('disabled', false);
                    return;
                }
                
                // Vérifier qu'il y a au moins un point
                if (pointsData.length === 0) {
                    Toastify({
                        text: 'Veuillez ajouter au moins un point statique.',
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#ef4444"
                    }).showToast();
                    
                    // Masquer le spinner
                    $button.find('.indicator-label').removeClass('d-none');
                    $button.find('.indicator-progress').addClass('d-none');
                    $button.prop('disabled', false);
                    return;
                }
                
                formData.append('points_statique', JSON.stringify(pointsData));
            }

            // Ajouter les champs de la section (sauf points_statique qui est traité séparément)
            if (sectionFields[sectionName] && sectionName !== 'points_statique') {
                sectionFields[sectionName].forEach(fieldName => {
                    const $field = $(`[name="${fieldName}"]`);
                    if ($field.length) {
                        if ($field.is('input[type="file"]')) {
                            const file = $field[0].files[0];
                            if (file) {
                                formData.append(fieldName, file);
                            }
                        } else {
                            formData.append(fieldName, $field.val() || '');
                        }
                    }
                });
            }

            // Afficher le spinner
            $button.find('.indicator-label').addClass('d-none');
            $button.find('.indicator-progress').removeClass('d-none');
            $button.prop('disabled', true);

            // Envoyer la requête AJAX
            $.ajax({
                url: '{{ route("arrondissement.save-section") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    // Afficher le badge de succès
                    $badge.fadeIn();

                    // Afficher une notification
                    Toastify({
                        text: response.message || "Section enregistrée avec succès",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#50cd90"
                    }).showToast();

                    // Masquer le spinner
                    $button.find('.indicator-label').removeClass('d-none');
                    $button.find('.indicator-progress').addClass('d-none');
                    $button.prop('disabled', false);
                },
                error: function (xhr) {
                    const errorMessage = xhr.responseJSON?.message || "Une erreur est survenue lors de l'enregistrement";

                    Toastify({
                        text: errorMessage,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#ef4444"
                    }).showToast();

                    // Masquer le spinner
                    $button.find('.indicator-label').removeClass('d-none');
                    $button.find('.indicator-progress').addClass('d-none');
                    $button.prop('disabled', false);
                }
            });
        }

        // Gestionnaires d'événements pour les boutons d'enregistrement
        $('#btn_save_infos_generales').on('click', function () {
            saveSection('infos_generales', '#btn_save_infos_generales', '#badge_infos_generales');
        });

        $('#btn_save_points_statique').on('click', function () {
            saveSection('points_statique', '#btn_save_points_statique', '#badge_points_statique');
        });

        $('#btn_save_cartographie').on('click', function () {
            saveSection('cartographie', '#btn_save_cartographie', '#badge_cartographie');
        });

        $('#btn_save_niveaux_champ').on('click', function () {
            saveSection('niveaux_champ', '#btn_save_niveaux_champ', '#badge_niveaux_champ');
        });

        $('#btn_save_notes_tableaux').on('click', function () {
            saveSection('notes_tableaux', '#btn_save_notes_tableaux', '#badge_notes_tableaux');
        });
    });
</script>

