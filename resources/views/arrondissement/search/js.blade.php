  <script>
        $(document).ready(function () {
            let searchTimeout;
            let isLoading = false;
            
            // Fonction pour afficher le spinner
            function showSpinner() {
                if (!isLoading) {
                    isLoading = true;
                    const spinnerHtml = `
                        <div class="d-flex justify-content-center align-items-center" style="min-height: 300px;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                        </div>
                    `;
                    $('#kt_content_container').html(spinnerHtml);
                }
            }
            
            // Fonction pour masquer le spinner
            function hideSpinner() {
                isLoading = false;
            }
            
            $('#arrondissementSearch').on('keyup', function () {
                let query = $(this).val();
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    showSpinner();
                    
                  
                    $.ajax({
                        url: "{{ route('arrondissements.datapart') }}",
                        type: "GET",
                        data: { search: query },
                        success: function (html) {
                            $('#kt_content_container').html(html);
                            hideSpinner();
                        },
                        error: function() {
                            console.error('Erreur lors de la recherche');
                            hideSpinner();
                            // Afficher un message d'erreur
                            $('#kt_content_container').html(`
                                <div class="alert alert-danger" role="alert">
                                    Une erreur est survenue lors de la recherche.
                                </div>
                            `);
                        }
                    });
                }, 300);
            });
        });
    </script>