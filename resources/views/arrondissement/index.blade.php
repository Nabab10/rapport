@extends('layouts.app')

@section('title', 'Delcom Group')

@section('content')
    <div class="md:mt-5 max-w-6xl rounded-lg mx-auto flex flex-col items-center">

        <!-- Bouton Télécharger Exemple aligné à droite -->
        <div class="flex w-full justify-end mb-4">
            <a href="#" download
                class="flex items-center gap-2 text-sm font-medium px-4 py-2 rounded-lg text-orange-500 transition">
                <!-- Icône download -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                </svg>
                Exemplaire
            </a>
        </div>

        <form action="{{ route('arrondissement.upload') }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-6 md:mt-10 w-full">
            @csrf

            <!-- Ligne 1 : deux images côte à côte -->
            <div class="flex gap-6 w-full">
                <!-- Cartographie de la zone -->
                <div class="flex-1">
                    <label class="block mb-2 text-gray-700 font-medium">Cartographie de la zone :</label>
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer hover:border-orange-400 transition">
                        <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16V4m0 0L3 8m4-4l4 4M17 8h4M3 20h18M3 12h18" />
                        </svg>
                        <span class="mt-2 text-sm text-gray-600">Cliquez pour choisir une image</span>
                        <input type="file" name="cartographie_zone" accept="image/png, image/jpeg, image/jpg"
                            class="hidden" />
                    </label>
                </div>

                <!-- Cartographie avec points statiques -->
                <div class="flex-1">
                    <label class="block mb-2 text-gray-700 font-medium">Cartographie de la zone avec points statiques
                        :</label>
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer hover:border-orange-400 transition">
                        <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16V4m0 0L3 8m4-4l4 4M17 8h4M3 20h18M3 12h18" />
                        </svg>
                        <span class="mt-2 text-sm text-gray-600">Cliquez pour choisir une image</span>
                        <input type="file" name="cartographie_points" accept="image/png, image/jpeg, image/jpg"
                            class="hidden" />
                    </label>
                </div>
            </div>
            <!-- Ligne 3 : Inputs pour les niveaux de champ (en image aussi) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-gray-700 font-medium">Niveau du champ 2G :</label>
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer hover:border-orange-400 transition">
                        <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16V4m0 0L3 8m4-4l4 4M17 8h4M3 20h18M3 12h18" />
                        </svg>
                        <span class="mt-2 text-sm text-gray-600">Cliquez pour choisir une image</span>
                        <input type="file" name="niveau_champ_2g" accept="image/png, image/jpeg, image/jpg"
                            class="hidden" />
                    </label>
                </div>

                <div>
                    <label class="block mb-2 text-gray-700 font-medium">Niveau du champ 3G :</label>
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer hover:border-orange-400 transition">
                        <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16V4m0 0L3 8m4-4l4 4M17 8h4M3 20h18M3 12h18" />
                        </svg>
                        <span class="mt-2 text-sm text-gray-600">Cliquez pour choisir une image</span>
                        <input type="file" name="niveau_champ_3g" accept="image/png, image/jpeg, image/jpg"
                            class="hidden" />
                    </label>
                </div>

                <div>
                    <label class="block mb-2 text-gray-700 font-medium">Niveau du champ 4G :</label>
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer hover:border-orange-400 transition">
                        <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16V4m0 0L3 8m4-4l4 4M17 8h4M3 20h18M3 12h18" />
                        </svg>
                        <span class="mt-2 text-sm text-gray-600">Cliquez pour choisir une image</span>
                        <input type="file" name="niveau_champ_4g" accept="image/png, image/jpeg, image/jpg"
                            class="hidden" />
                    </label>
                </div>

                <div>
                    <label class="block mb-2 text-gray-700 font-medium">Niveau du champ 4G (bande 800 MHz) :</label>
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer hover:border-orange-400 transition">
                        <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16V4m0 0L3 8m4-4l4 4M17 8h4M3 20h18M3 12h18" />
                        </svg>
                        <span class="mt-2 text-sm text-gray-600">Cliquez pour choisir une image</span>
                        <input type="file" name="niveau_champ_4g_800" accept="image/png, image/jpeg, image/jpg"
                            class="hidden" />
                    </label>
                </div>
            </div>

            <!-- Ligne 4 : Excel -->
            <div class="w-full">
                <label class="block mb-2 text-gray-700 font-medium">Sélectionnez votre fichier Excel :</label>
                <input type="file" name="excel_file" accept=".xls,.xlsx"
                    class="block w-full p-3 border rounded-lg text-gray-700 focus:outline-none focus:ring-1 focus:ring-orange-400">
            </div>

            <!-- Bouton Upload -->
            <button type="submit" id="submitBtn"
                class="w-full mt-4 px-6 py-3 bg-orange-500 text-white rounded-lg font-medium hover:bg-orange-600 transition flex items-center justify-center gap-2">
                <span id="btnText">Generer</span>
                <svg id="btnSpinner" class="hidden w-5 h-5 text-white animate-spin" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 01-8 8z"></path>
                </svg>
            </button>
        </form>

    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<script>
    $(document).ready(function () {
        // Afficher le nom du fichier choisi
        $("input[type='file']").on("change", function () {
            const fileName = this.files[0] ? this.files[0].name : "Cliquez pour choisir une image";
            $(this).closest("label").find("span").text(fileName);
        });

        $("form").on("submit", function (e) {
            e.preventDefault();

            // Récupération des fichiers
            const cartographieZone = $("input[name='cartographie_zone']")[0].files[0];
            const cartographiePoints = $("input[name='cartographie_points']")[0].files[0];
            const champ2g = $("input[name='niveau_champ_2g']")[0].files[0];
            const champ3g = $("input[name='niveau_champ_3g']")[0].files[0];
            const champ4g = $("input[name='niveau_champ_4g']")[0].files[0];
            const champ4g800 = $("input[name='niveau_champ_4g_800']")[0].files[0];
            const excelFile = $("input[name='excel_file']")[0].files[0];

            // Vérifications
            if (!cartographieZone) {
                showError("Veuillez sélectionner l'image de la cartographie de la zone !");
                return;
            }
            if (!cartographiePoints) {
                showError("Veuillez sélectionner l'image avec les points statiques !");
                return;
            }
            if (!champ2g) {
                showError("Veuillez sélectionner l'image du niveau de champ 2G !");
                return;
            }
            if (!champ3g) {
                showError("Veuillez sélectionner l'image du niveau de champ 3G !");
                return;
            }
            if (!champ4g) {
                showError("Veuillez sélectionner l'image du niveau de champ 4G !");
                return;
            }
            if (!champ4g800) {
                showError("Veuillez sélectionner l'image du niveau de champ 4G (800 MHz) !");
                return;
            }
            if (!excelFile) {
                showError("Veuillez sélectionner le fichier Excel !");
                return;
            }

            let formData = new FormData(this);

            // Désactiver bouton et afficher spinner
            $("#submitBtn").prop("disabled", true).addClass("opacity-70 cursor-not-allowed");
            $("#btnText").text("En cours...");
            $("#btnSpinner").removeClass("hidden");

            $.ajax({
                url: $(this).attr("action"),
                method: $(this).attr("method"),
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    const a = document.createElement("a");
                    a.href = response.download_url;
                    a.setAttribute("download", response.file_name);
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                },
                error: function (xhr) {
                    let message = "Une erreur est survenue.";
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        message = Object.values(xhr.responseJSON.errors).flat().join(" ");
                    }
                    showError(message);
                },
                complete: function () {
                    $("#submitBtn").prop("disabled", false).removeClass("opacity-70 cursor-not-allowed");
                    $("#btnText").text("Generer");
                    $("#btnSpinner").addClass("hidden");
                }
            });
        });

        // Fonction générique pour les erreurs
        function showError(message) {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "#f56565",
            }).showToast();
        }
    });
</script>