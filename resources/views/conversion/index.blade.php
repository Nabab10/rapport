@extends('layouts.app')

@section('title', 'Delcom Group')

@section('content')
    <div class="md:mt-5 container mx-auto rounded-lg">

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
        <!-- Formulaire -->
        <form action="{{ route('conversion.upload') }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-6 md:mt-10">
            @csrf

            <div class="flex flex-col gap-6 md:w-[700px]">

                <!-- Input pour Cartographie de la zone -->
                <div>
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

                <!-- Input pour Cartographie avec points statiques -->
                <div>
                    <label class="block mb-2 text-gray-700 font-medium">Cartographie de la zone avec points statiques
                        retenus :</label>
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

                <!-- Input Excel (placé en dernier avant le bouton) -->
                <div>
                    <label class="block mb-2 text-gray-700 font-medium">Sélectionnez votre fichier Excel :</label>
                    <input type="file" name="excel_file" accept=".xls,.xlsx"
                        class="block w-full p-3 border rounded-lg text-gray-700 focus:outline-none focus:ring-1 focus:ring-orange-400">
                </div>
            </div>

            <!-- Bouton Upload -->
            <button type="submit" id="submitBtn"
                class="max-w-[700px] mt-4 px-6 py-3 bg-orange-500 text-white rounded-lg font-medium hover:bg-orange-600 transition flex items-center justify-center gap-2">
                <span id="btnText">Convertir</span>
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
            const fileName = this.files[0] ? this.files[0].name : "Aucun fichier choisi";
            $(this).closest("label").find("span").text(fileName);
        });

        $("form").on("submit", function (e) {
            e.preventDefault();

            // Récupération des fichiers
            const cartographieZone = $("input[name='cartographie_zone']")[0].files[0];
            const cartographiePoints = $("input[name='cartographie_points']")[0].files[0];
            const excelFile = $("input[name='excel_file']")[0].files[0];

            // Vérification des fichiers individuellement
            if (!cartographieZone) {
                Toastify({
                    text: "Veuillez sélectionner l'image de la cartographie de la zone !",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#f56565",
                }).showToast();
                return;
            }
            if (!cartographiePoints) {
                Toastify({
                    text: "Veuillez sélectionner l'image avec les points statiques !",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#f56565",
                }).showToast();
                return;
            }
            if (!excelFile) {
                Toastify({
                    text: "Veuillez sélectionner le fichier Excel !",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#f56565",
                }).showToast();
                return;
            }

            let formData = new FormData(this);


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
                    window.location.href = response;
                },
                error: function (xhr) {
                    let message = "Une erreur est survenue, réessayez.";

         
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        message = "";
                        const errors = xhr.responseJSON.errors;
                        for (const key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                message += errors[key].join(", ") + " ";
                            }
                        }
                    }
                    // Afficher le message avec Toastify
                    Toastify({
                        text: message.trim(),
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#f56565",
                    }).showToast();
                },
                complete: function () {
                    $("#submitBtn").prop("disabled", false).removeClass("opacity-70 cursor-not-allowed");
                    $("#btnText").text("Convertir");
                    $("#btnSpinner").addClass("hidden");
                }
            });

        });
    });

</script>