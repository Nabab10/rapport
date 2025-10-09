@extends('layouts.app')

@section('title', 'Dashbord')

@section('content')
    <div class="container mx-auto px-4 py-8 md:py-12">
        <!-- Header Section -->
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Tableau de bord</h1>
            <p class="text-gray-500">Vue d'ensemble de vos données</p>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
            <!-- Arrondissements Card -->
            <a href="{{ route('arrondissement.index') }}" class="group">
                <div
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-8 h-64 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02]">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute -right-8 -top-8 w-40 h-40 bg-white rounded-full"></div>
                        <div class="absolute -left-4 -bottom-4 w-32 h-32 bg-white rounded-full"></div>
                    </div>

                    <!-- Content -->
                    <div class="relative h-full flex flex-col justify-between">
                        <!-- Header -->
                        <div class="flex items-start justify-between">
                            <div>
                                <div
                                    class="inline-flex items-center justify-center w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-white mb-1">Arrondissements</h3>
                                <p class="text-blue-100 text-sm">Gérer les arrondissements</p>
                            </div>
                            <div
                                class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white/20 backdrop-blur-sm rounded-full p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div>
                            <div class="text-5xl font-bold text-white mb-2">—</div>
                            <div class="flex items-center text-blue-100 text-sm">
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                                Total enregistré
                            </div>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Communes Card -->
            <div class="group cursor-pointer">
                <div
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-500 via-emerald-600 to-emerald-700 p-8 h-64 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02]">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute -right-8 -top-8 w-40 h-40 bg-white rounded-full"></div>
                        <div class="absolute -left-4 -bottom-4 w-32 h-32 bg-white rounded-full"></div>
                    </div>

                    <!-- Content -->
                    <div class="relative h-full flex flex-col justify-between">
                        <!-- Header -->
                        <div class="flex items-start justify-between">
                            <div>
                                <div
                                    class="inline-flex items-center justify-center w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-white mb-1">Communes</h3>
                                <p class="text-emerald-100 text-sm">Gérer les communes</p>
                            </div>
                            <div
                                class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white/20 backdrop-blur-sm rounded-full p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div>
                            <div class="text-5xl font-bold text-white mb-2">—</div>
                            <div class="flex items-center text-emerald-100 text-sm">
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                                Total enregistré
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Axes Routiers Card -->
            <div class="group cursor-pointer">
                <div
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-orange-500 via-orange-600 to-orange-700 p-8 h-64 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02]">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute -right-8 -top-8 w-40 h-40 bg-white rounded-full"></div>
                        <div class="absolute -left-4 -bottom-4 w-32 h-32 bg-white rounded-full"></div>
                    </div>

                    <!-- Content -->
                    <div class="relative h-full flex flex-col justify-between">
                        <!-- Header -->
                        <div class="flex items-start justify-between">
                            <div>
                                <div
                                    class="inline-flex items-center justify-center w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-white mb-1">Axes Routiers</h3>
                                <p class="text-orange-100 text-sm">Gérer les axes routiers</p>
                            </div>
                            <div
                                class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white/20 backdrop-blur-sm rounded-full p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div>
                            <div class="text-5xl font-bold text-white mb-2">—</div>
                            <div class="flex items-center text-orange-100 text-sm">
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                                Total enregistré
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rapports Card -->
            <a href="{{ route('rapport.index') }}" class="group">
                <div
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-purple-500 via-purple-600 to-purple-700 p-8 h-64 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02]">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute -right-8 -top-8 w-40 h-40 bg-white rounded-full"></div>
                        <div class="absolute -left-4 -bottom-4 w-32 h-32 bg-white rounded-full"></div>
                    </div>

                    <!-- Content -->
                    <div class="relative h-full flex flex-col justify-between">
                        <!-- Header -->
                        <div class="flex items-start justify-between">
                            <div>
                                <div
                                    class="inline-flex items-center justify-center w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-white mb-1">Rapports</h3>
                                <p class="text-purple-100 text-sm">Consulter les rapports</p>
                            </div>
                            <div
                                class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white/20 backdrop-blur-sm rounded-full p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div>
                            <div class="text-5xl font-bold text-white mb-2">—</div>
                            <div class="flex items-center text-purple-100 text-sm">
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                                Rapports générés
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
@endsection


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<script>


</script>