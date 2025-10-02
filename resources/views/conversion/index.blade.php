@extends('layouts.app')

@section('title', 'Delcom Group')

@section('content')
    <div class="md:mt-5 container mx-auto rounded-lg">

        <!-- Bouton Télécharger Exemple aligné à droite -->
        <div class="flex w-full justify-end mb-4">
            <a href="#" download
                class="flex items-center gap-2 text-sm font-medium px-4 py-2 rounded-lg text-orange-500  transition">
                <!-- Icône download -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                </svg>
                Exemplaire
            </a>
        </div>

        <div class="mb-6">
            <p class="text-gray-700">
                Importez votre fichier Word ou PDF ci-dessous pour le convertir automatiquement en Excel.
                Vous pouvez également télécharger un fichier exemple pour tester le format attendu.
            </p>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('conversion.upload') }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col md:flex-row items-start md:items-center gap-4 md:mt-32">
            @csrf
            <!-- Input file -->
            <div class="md:w-[700px]">
                <label class="block mb-2 text-gray-700 font-medium">Sélectionnez votre fichier Excel :</label>
                <input type="file" name="excel_file" accept=".xls,.xlsx"
                    class="block w-full p-3 border rounded-lg text-gray-700 focus:outline-none focus:ring-1 focus:ring-orange-400"
                    required>
            </div>

            <!-- Bouton Upload -->
            <button type="submit"
                class="mt-4 md:mt-8 px-6 py-3 bg-orange-500 text-white rounded-lg font-medium hover:bg-orange-600 transition">
                Convertir
            </button>
        </form>
    </div>

@endsection