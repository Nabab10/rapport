@extends('layouts.app')

@section('title', 'Delcom Group')

@section('content')
    <div class="container mx-auto py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Arrondissements</h1>
                    <p class="text-gray-500">Téléchargez vos fichiers de cartographie et générez votre rapport</p>
                </div>
                <a href="#" download
                    class="flex items-center gap-2 px-5 py-2.5 border-2 border-dashed border-orange-500 text-orange-600  font-medium hover:bg-orange-50 hover:shadow-md hover:scale-105 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                    </svg>
                    Exemplaire
                </a>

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
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                        </div>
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
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                            </svg>
                        </div>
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
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>

                <!-- Section 3: Graphiques -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Graphiques</h2>
                            <p class="text-sm text-gray-500">Téléchargez les graphiques pour chaque technologie</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Graphique 2G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Graphique 2G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-indigo-500 transition-colors"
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
                                <input type="file" name="graphique_2g" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Graphique 3G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Graphique 3G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-indigo-500 transition-colors"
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
                                <input type="file" name="graphique_3g" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Graphique 4G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Graphique 4G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-indigo-500 transition-colors"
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
                                <input type="file" name="graphique_4g" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Graphique 4G 800MHz -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Graphique 4G (800 MHz)</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-indigo-500 transition-colors"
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
                                <input type="file" name="graphique_4g_800" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>

                <!-- Section 4: Histogrammes Service Voix -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Histogrammes Service Voix</h2>
                            <p class="text-sm text-gray-500">Téléchargez les histogrammes du service voix</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Histogramme communications réussies -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux communications réussies</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-pink-50 hover:border-pink-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-pink-500 transition-colors"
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
                                <input type="file" name="histo_voix_reussi" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Histogramme blocage appels -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux blocage appels</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-pink-50 hover:border-pink-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-pink-500 transition-colors"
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
                                <input type="file" name="histo_voix_blocage" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Histogramme coupure appels -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux coupure appels</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-pink-50 hover:border-pink-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-pink-500 transition-colors"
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
                                <input type="file" name="histo_voix_coupure" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Histogramme note MOS -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme note moyenne MOS</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-pink-50 hover:border-pink-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-pink-500 transition-colors"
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
                                <input type="file" name="histo_voix_mos" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>

                <!-- Section 5: Histogrammes Service SMS -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Histogrammes Service SMS</h2>
                            <p class="text-sm text-gray-500">Téléchargez l'histogramme du service SMS</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Histogramme SMS -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux succès envoi/réception SMS (< 6s)</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-teal-50 hover:border-teal-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-teal-500 transition-colors"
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
                                <input type="file" name="histo_sms_succes" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>

                <!-- Section 6: Histogrammes HTTP WEB 3G -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Histogrammes HTTP WEB 3G</h2>
                            <p class="text-sm text-gray-500">Téléchargez les histogrammes du service Data 3G</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Histogramme 3G réussi -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux connexions réussies 3G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-cyan-50 hover:border-cyan-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-cyan-500 transition-colors"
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
                                <input type="file" name="histo_3g_reussi" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Histogramme 3G échoué -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux connexions échouées 3G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-cyan-50 hover:border-cyan-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-cyan-500 transition-colors"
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
                                <input type="file" name="histo_3g_echec" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Histogramme FTP DL 3G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux échec FTP DL-3G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-cyan-50 hover:border-cyan-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-cyan-500 transition-colors"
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
                                <input type="file" name="histo_3g_ftp_dl" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Histogramme FTP UL 3G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux échec FTP UL-3G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-cyan-50 hover:border-cyan-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-cyan-500 transition-colors"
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
                                <input type="file" name="histo_3g_ftp_ul" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>

                <!-- Section 7: Histogrammes HTTP WEB 4G -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Histogrammes HTTP WEB 4G</h2>
                            <p class="text-sm text-gray-500">Téléchargez les histogrammes du service Data 4G</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Histogramme 4G échoué -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux connexions échouées 4G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-amber-50 hover:border-amber-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-amber-500 transition-colors"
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
                                <input type="file" name="histo_4g_echec" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Histogramme 4G réussi -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux connexions réussies 4G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-amber-50 hover:border-amber-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-amber-500 transition-colors"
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
                                <input type="file" name="histo_4g_reussi" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Histogramme FTP DL 4G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux échec FTP DL-4G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-amber-50 hover:border-amber-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-amber-500 transition-colors"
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
                                <input type="file" name="histo_4g_ftp_dl" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>

                        <!-- Histogramme FTP UL 4G -->
                        <div class="group">
                            <label class="block mb-3 text-sm font-semibold text-gray-700">Histogramme taux échec FTP UL-4G</label>
                            <label
                                class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-amber-50 hover:border-amber-400 transition-all duration-200 group-hover:shadow-md overflow-hidden">
                                <div
                                    class="upload-placeholder flex flex-col items-center justify-center pt-5 pb-6 transition-opacity duration-300">
                                    <svg class="w-12 h-12 text-gray-400 group-hover:text-amber-500 transition-colors"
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
                                <input type="file" name="histo_4g_ftp_ul" accept="image/png, image/jpeg, image/jpg"
                                    class="hidden file-input" />
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>

                <!-- Section 8: Fichier Excel -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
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
            const graphique2g = $("input[name='graphique_2g']")[0].files[0];
            const graphique3g = $("input[name='graphique_3g']")[0].files[0];
            const graphique4g = $("input[name='graphique_4g']")[0].files[0];
            const graphique4g800 = $("input[name='graphique_4g_800']")[0].files[0];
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
            if (!graphique2g) {
                showError("Veuillez sélectionner le graphique 2G !");
                return;
            }
            if (!graphique3g) {
                showError("Veuillez sélectionner le graphique 3G !");
                return;
            }
            if (!graphique4g) {
                showError("Veuillez sélectionner le graphique 4G !");
                return;
            }
            if (!graphique4g800) {
                showError("Veuillez sélectionner le graphique 4G (800 MHz) !");
                return;
            }

            // Histogrammes Service Voix
            const histoVoixReussi = $("input[name='histo_voix_reussi']")[0].files[0];
            const histoVoixBlocage = $("input[name='histo_voix_blocage']")[0].files[0];
            const histoVoixCoupure = $("input[name='histo_voix_coupure']")[0].files[0];
            const histoVoixMos = $("input[name='histo_voix_mos']")[0].files[0];

            if (!histoVoixReussi) {
                showError("Veuillez sélectionner l'histogramme des communications réussies !");
                return;
            }
            if (!histoVoixBlocage) {
                showError("Veuillez sélectionner l'histogramme du taux de blocage !");
                return;
            }
            if (!histoVoixCoupure) {
                showError("Veuillez sélectionner l'histogramme du taux de coupure !");
                return;
            }
            if (!histoVoixMos) {
                showError("Veuillez sélectionner l'histogramme de la note MOS !");
                return;
            }

            // Histogramme Service SMS
            const histoSmsSucces = $("input[name='histo_sms_succes']")[0].files[0];
            if (!histoSmsSucces) {
                showError("Veuillez sélectionner l'histogramme du service SMS !");
                return;
            }

            // Histogrammes HTTP WEB 3G
            const histo3gReussi = $("input[name='histo_3g_reussi']")[0].files[0];
            const histo3gEchec = $("input[name='histo_3g_echec']")[0].files[0];
            const histo3gFtpDl = $("input[name='histo_3g_ftp_dl']")[0].files[0];
            const histo3gFtpUl = $("input[name='histo_3g_ftp_ul']")[0].files[0];

            if (!histo3gReussi) {
                showError("Veuillez sélectionner l'histogramme des connexions réussies 3G !");
                return;
            }
            if (!histo3gEchec) {
                showError("Veuillez sélectionner l'histogramme des connexions échouées 3G !");
                return;
            }
            if (!histo3gFtpDl) {
                showError("Veuillez sélectionner l'histogramme FTP DL-3G !");
                return;
            }
            if (!histo3gFtpUl) {
                showError("Veuillez sélectionner l'histogramme FTP UL-3G !");
                return;
            }

            // Histogrammes HTTP WEB 4G
            const histo4gEchec = $("input[name='histo_4g_echec']")[0].files[0];
            const histo4gReussi = $("input[name='histo_4g_reussi']")[0].files[0];
            const histo4gFtpDl = $("input[name='histo_4g_ftp_dl']")[0].files[0];
            const histo4gFtpUl = $("input[name='histo_4g_ftp_ul']")[0].files[0];

            if (!histo4gEchec) {
                showError("Veuillez sélectionner l'histogramme des connexions échouées 4G !");
                return;
            }
            if (!histo4gReussi) {
                showError("Veuillez sélectionner l'histogramme des connexions réussies 4G !");
                return;
            }
            if (!histo4gFtpDl) {
                showError("Veuillez sélectionner l'histogramme FTP DL-4G !");
                return;
            }
            if (!histo4gFtpUl) {
                showError("Veuillez sélectionner l'histogramme FTP UL-4G !");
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