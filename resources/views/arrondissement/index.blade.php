@extends('layouts.app')

@section('title', 'Delcom Group')

@section('content')
    <div class="container mx-auto py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500">Téléchargez vos fichiers de cartographie et générez votre rapport</p>
                </div>
                <div class="flex items-center justify-between">
                    
                    <a href="{{ asset('storage/Arrondissement_template.xlsx') }}" download
                        class="flex items-center gap-2 px-5 py-2.5 border-2 border-dashed border-orange-500 text-orange-600 font-medium hover:bg-orange-50 hover:shadow-md hover:scale-105 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                        </svg>
                        Exemplaire
                    </a>

                </div>

            </div>
        </div>
        <!-- Form Card -->
        <div class="">
            <form action="{{ route('arrondissement.upload') }}" method="POST" enctype="multipart/form-data"
                class="space-y-8">
                @csrf

                <!-- Section 1: Cartographie -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Cartographie de la zone</h2>
                            <p class="text-sm text-gray-500">Téléchargez les images de cartographie</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Cartographie de la zone -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Cartographie de la zone</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-blue-50 hover:border-blue-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-blue-500 transition-colors"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600 font-medium">Cliquez pour choisir</p>
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG (MAX. 10MB)</p>
                                </div>
                                <img
                                    class="image-preview absolute inset-0 w-full h-full object-cover opacity-0 pointer-events-none transition-opacity duration-300" />
                                <div
                                    class="file-name-display absolute bottom-0 left-0 right-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity duration-300">
                                    <p class="text-gray-800 text-xs font-medium truncate flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="file-name-text"></span>
                                    </p>
                                </div>
                                <input type="file" name="cartographie_zone" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Cartographie avec points statiques -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Cartographie avec points
                                statiques</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-blue-50 hover:border-blue-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-blue-500 transition-colors"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600 font-medium">Cliquez pour choisir</p>
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG (MAX. 10MB)</p>
                                </div>
                                <img
                                    class="image-preview absolute inset-0 w-full h-full object-cover opacity-0 pointer-events-none transition-opacity duration-300" />
                                <div
                                    class="file-name-display absolute bottom-0 left-0 right-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity duration-300">
                                    <p class="text-gray-800 text-xs font-medium truncate flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="file-name-text"></span>
                                    </p>
                                </div>
                                <input type="file" name="cartographie_points" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>
                <!-- Section 2: Niveaux de champ -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                      
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Niveaux de champ</h2>
                            <p class="text-sm text-gray-500">Téléchargez les images des niveaux de signal</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- 2G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Niveau du champ 2G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-emerald-50 hover:border-emerald-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-emerald-500 transition-colors"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600 font-medium">Cliquez pour choisir</p>
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG (MAX. 10MB)</p>
                                </div>
                                <img
                                    class="image-preview absolute inset-0 w-full h-full object-cover opacity-0 pointer-events-none transition-opacity duration-300" />
                                <div
                                    class="file-name-display absolute bottom-0 left-0 right-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity duration-300">
                                    <p class="text-gray-800 text-xs font-medium truncate flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="file-name-text"></span>
                                    </p>
                                </div>
                                <input type="file" name="niveau_champ_2g" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                            <textarea name="note_niveau_champ_2g" placeholder="Note (optionnel)" rows="3"
                                class="mt-3 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm resize-y"></textarea>
                        </div>


                        <!-- 3G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Niveau du champ 3G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-emerald-50 hover:border-emerald-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-emerald-500 transition-colors"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600 font-medium">Cliquez pour choisir</p>
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG (MAX. 10MB)</p>
                                </div>
                                <img
                                    class="image-preview absolute inset-0 w-full h-full object-cover opacity-0 pointer-events-none transition-opacity duration-300" />
                                <div
                                    class="file-name-display absolute bottom-0 left-0 right-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity duration-300">
                                    <p class="text-gray-800 text-xs font-medium truncate flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="file-name-text"></span>
                                    </p>
                                </div>
                                <input type="file" name="niveau_champ_3g" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                            <textarea name="note_niveau_champ_3g" placeholder="Note (optionnel)" rows="3"
                                class="mt-3 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm resize-y"></textarea>
                        </div>

                        <!-- 4G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Niveau du champ 4G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-emerald-50 hover:border-emerald-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-emerald-500 transition-colors"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600 font-medium">Cliquez pour choisir</p>
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG (MAX. 10MB)</p>
                                </div>
                                <img
                                    class="image-preview absolute inset-0 w-full h-full object-cover opacity-0 pointer-events-none transition-opacity duration-300" />
                                <div
                                    class="file-name-display absolute bottom-0 left-0 right-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity duration-300">
                                    <p class="text-gray-800 text-xs font-medium truncate flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="file-name-text"></span>
                                    </p>
                                </div>
                                <input type="file" name="niveau_champ_4g" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                            <textarea name="note_niveau_champ_4g" placeholder="Note (optionnel)" rows="3"
                                class="mt-3 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm resize-y"></textarea>
                        </div>

                        <!-- 4G 800MHz -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Niveau du champ 4G (800
                                MHz)</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-emerald-50 hover:border-emerald-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-emerald-500 transition-colors"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600 font-medium">Cliquez pour choisir</p>
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG (MAX. 10MB)</p>
                                </div>
                                <img
                                    class="image-preview absolute inset-0 w-full h-full object-cover opacity-0 pointer-events-none transition-opacity duration-300" />
                                <div
                                    class="file-name-display absolute bottom-0 left-0 right-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity duration-300">
                                    <p class="text-gray-800 text-xs font-medium truncate flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="file-name-text"></span>
                                    </p>
                                </div>
                                <input type="file" name="niveau_champ_4g_800" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                            <textarea name="note_niveau_champ_4g_800" placeholder="Note (optionnel)" rows="3"
                                class="mt-3 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm resize-y"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>




                <!-- Divider -->
                <div class="border-t border-gray-200"></div>

                <!-- Section: Notes pour les tableaux -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                       
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Notes pour les tableaux de résultats</h2>
                            <p class="text-sm text-gray-500">Ajoutez des notes optionnelles pour chaque tableau de résultats</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Note pour Tableau Voix -->
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-700">Note pour le tableau des résultats du service Voix</label>
                            <textarea name="note_tableau_voix" placeholder="Note (optionnel)" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm resize-y"></textarea>
                        </div>

                        <!-- Note pour Tableau SMS -->
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-700">Note pour le tableau des résultats du service SMS</label>
                            <textarea name="note_tableau_sms" placeholder="Note (optionnel)" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm resize-y"></textarea>
                        </div>

                        <!-- Note pour Tableau HTTP WEB 3G -->
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-700">Note pour le tableau des résultats de HTTP WEB 3G</label>
                            <textarea name="note_tableau_http_web_3g" placeholder="Note (optionnel)" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm resize-y"></textarea>
                        </div>

                        <!-- Note pour Tableau FTP 3G -->
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-700">Note pour le tableau des résultats de FTP 3G</label>
                            <textarea name="note_tableau_ftp_3g" placeholder="Note (optionnel)" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm resize-y"></textarea>
                        </div>

                        <!-- Note pour Tableau HTTP WEB 4G -->
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-700">Note pour le tableau des résultats de HTTP WEB 4G</label>
                            <textarea name="note_tableau_http_web_4g" placeholder="Note (optionnel)" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm resize-y"></textarea>
                        </div>

                        <!-- Note pour Tableau FTP 4G -->
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-700">Note pour le tableau des résultats de FTP 4G</label>
                            <textarea name="note_tableau_ftp_4g" placeholder="Note (optionnel)" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm resize-y"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 8: Fichier Excel -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Fichier de données</h2>
                            <p class="text-sm text-gray-500">Téléchargez votre fichier Excel</p>
                        </div>
                    </div>

                    <div class="relative">
                        <input type="file" name="excel_file" accept=".xls,.xlsx" id="excelInput"
                            class="block w-[720px] text-sm text-gray-700 file:mr-4 file:py-5 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 file:cursor-pointer cursor-pointer border-2 border-gray-300 rounded-xl focus:outline-none focus:border-purple-400 transition-all duration-200">
                    </div>
                </div>
                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit" id="submitBtn"
                        class="w-[200px] px-6 py-3 border-2 border-dashed border-orange-500 text-orange-600 rounded-xl font-semibold text-lg transition-all duration-200 flex items-center justify-center gap-3 group hover:bg-orange-50 hover:shadow-md hover:scale-105">

                        <span id="btnText">Générer</span>

                        <svg id="btnSpinner" class="hidden w-6 h-6 text-orange-500 animate-spin"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </button>

                </div>
            </form>
        </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<script>
    $(document).ready(function () {
        // Aperçu des images sélectionnées
        $(".file-input").on("change", function () {
            const file = this.files[0];
            const $label = $(this).closest("label");
            const $placeholder = $label.find(".upload-placeholder");
            const $preview = $label.find(".image-preview");
            const $fileNameDisplay = $label.find(".file-name-display");
            const $fileNameText = $label.find(".file-name-text");

            if (file && file.type.startsWith("image/")) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $preview.attr("src", e.target.result).removeClass("opacity-0").addClass("opacity-100");
                    $fileNameText.text(file.name);
                    $fileNameDisplay.removeClass("opacity-0").addClass("opacity-100");
                    $placeholder.addClass("opacity-0").removeClass("opacity-100");
                    $label.removeClass("border-gray-300").addClass("border-green-500 bg-green-50");
                };
                reader.readAsDataURL(file);
            }
        });

        // Afficher le nom du fichier Excel
        $("#excelInput").on("change", function () {
            const fileName = this.files[0] ? this.files[0].name : "Aucun fichier sélectionné";
            console.log("Fichier Excel sélectionné:", fileName);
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
            console.log(formData);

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