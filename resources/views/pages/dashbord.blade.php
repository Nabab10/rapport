@extends('layouts.app')

@section('title', 'Dashbord')

@section('content')
    <div class="container mx-auto md:mt-10">
        <!-- Grille 2 colonnes -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:gap-10">
            <!-- Arrondissements -->
            <a href="{{ route('arrondissement.index') }}">
                <div
                    class="rounded-xl p-7 h-56 md:h-72 bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow hover:shadow-xl transform hover:-translate-y-1 transition duration-200 cursor-pointer flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base md:text-lg uppercase tracking-wider opacity-90">Arrondissements</h3>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 opacity-90" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <div class="mt-6 text-4xl md:text-5xl font-bold">—</div>
                    <p class="text-sm mt-2 opacity-90">Total des arrondissements</p>
                </div>
            </a>

            <!-- Communes -->
            <div
                class="rounded-xl p-7 h-56 md:h-72 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow hover:shadow-xl transform hover:-translate-y-1 transition duration-200 cursor-pointer">
                <div class="flex items-center justify-between">
                    <h3 class="text-base md:text-lg uppercase tracking-wider opacity-90">Communes</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 opacity-90" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="mt-6 text-4xl md:text-5xl font-bold">—</div>
                <p class="text-sm mt-2 opacity-90">Total des communes</p>
            </div>

            <!-- Axes Routiers -->
            <div
                class="rounded-xl p-7 h-56 md:h-72 bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow hover:shadow-xl transform hover:-translate-y-1 transition duration-200 cursor-pointer">
                <div class="flex items-center justify-between">
                    <h3 class="text-base md:text-lg uppercase tracking-wider opacity-90">Axes Routiers</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 opacity-90" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="mt-6 text-4xl md:text-5xl font-bold">—</div>
                <p class="text-sm mt-2 opacity-90">Total des axes routiers</p>
            </div>

            <!-- Rapports -->
            <a href="{{ route('rapport.index') }}">
                <div
                    class="rounded-xl p-7 h-56 md:h-72 bg-gradient-to-br from-fuchsia-500 to-fuchsia-600 text-white shadow hover:shadow-xl transform hover:-translate-y-1 transition duration-200 cursor-pointer">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base md:text-lg uppercase tracking-wider opacity-90">Rapports</h3>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 opacity-90" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17v-6h6v6m2 4H7a2 2 0 01-2-2V7a2 2 0 012-2h5l2 2h5a2 2 0 012 2v10a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="mt-6 text-4xl md:text-5xl font-bold">—</div>
                    <p class="text-sm mt-2 opacity-90">Rapports générés</p>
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