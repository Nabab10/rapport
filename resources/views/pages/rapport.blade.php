@extends('layouts.app')

@section('title', 'Gestion des rapports')

@section('content')
    <div class="container mx-auto md:my-10">
        <!-- En-tête de la page -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    {{-- <h1 class="text-3xl font-bold text-gray-900">📊 Gestion des Rapports</h1> --}}
                    <p class="text-gray-600 mt-2">Consultez, filtrez et téléchargez vos rapports de mission</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg font-medium">
                        <span id="totalRapports">0</span> rapports
                    </span>
                </div>
            </div>
        </div>

        <!-- Barre de recherche et filtres -->
        <div class=" shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Recherche -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2"> Recherche</label>
                    <input type="text" id="searchInput" placeholder="Rechercher par nom, arrondissement, commune..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                </div>

                <!-- Filtre par date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">📅 Date</label>
                    <input type="date" id="filterDate"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                </div>

                <!-- Filtre par arrondissement -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">📍 Arrondissement</label>
                    <select id="filterArrondissement"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <option value="">Tous</option>
                        <!-- Options dynamiques -->
                    </select>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
                <button id="resetFilters"
                    class="px-4 py-2 text-gray-600 hover:text-gray-900 font-medium transition flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Réinitialiser</span>
                </button>

                <div class="flex items-center space-x-3">
                    <button id="exportExcel"
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-xl font-medium transition flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Exporter</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Tableau des rapports -->
        <div class=" shadow-lg overflow-hidden">
            <!-- En-tête du tableau -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                <h2 class="text-xl font-bold text-white">Liste des Rapports</h2>
            </div>

            <!-- Loader -->
            <div id="loader" class="flex justify-center items-center py-20">
                <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-blue-600"></div>
            </div>

            <!-- Tableau -->
            <div id="tableContainer" class="hidden overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b-2 border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                📄 Rapport
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                📍 Localisation
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                📅 Date
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                📊 Statut
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                                ⚙️ Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="rapportsTableBody" class="divide-y divide-gray-200">
                        <!-- Contenu dynamique -->
                    </tbody>
                </table>
            </div>

            <!-- Message vide -->
            <div id="emptyState" class="hidden text-center py-20">
                <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-4 text-xl font-medium text-gray-900">Aucun rapport trouvé</h3>
                <p class="mt-2 text-gray-500">Essayez de modifier vos filtres ou créez un nouveau rapport</p>
            </div>

            <!-- Pagination -->
            <div id="pagination" class="hidden bg-gray-50 px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Affichage de <span id="showingFrom" class="font-medium">1</span> à <span id="showingTo"
                            class="font-medium">10</span>
                        sur <span id="totalItems" class="font-medium">0</span> résultats
                    </div>
                    <div class="flex space-x-2" id="paginationButtons">
                        <!-- Boutons de pagination dynamiques -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de prévisualisation -->
    <div id="previewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 flex items-center justify-between">
                <h3 class="text-xl font-bold text-white">📄 Détails du Rapport</h3>
                <button id="closeModal" class="text-white hover:text-gray-200 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div id="modalContent" class="p-6">
                <!-- Contenu dynamique -->
            </div>
        </div>
    </div>

    <!-- Toastify -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <script>
        $(document).ready(function () {
            let allRapports = [];
            let filteredRapports = [];
            let currentPage = 1;
            const itemsPerPage = 10;

            // Données de démonstration (à remplacer par un appel API)
            const demoRapports = [
                {
                    id: 1,
                    nom: "RAPPORT MTN AKPAKPA COTONOU LITTORAL",
                    client: "MTN",
                    arrondissement: "AKPAKPA",
                    commune: "COTONOU",
                    departement: "LITTORAL",
                    zone: "Zone A",
                    date_debut: "2025-01-10",
                    date_fin: "2025-01-15",
                    created_at: "2025-01-15 14:30:00",
                    file_url: "/storage/rapport1.docx",
                    statut: "Conforme"
                },
                {
                    id: 2,
                    nom: "RAPPORT MOOV CADJEHOUN COTONOU LITTORAL",
                    client: "MOOV",
                    arrondissement: "CADJEHOUN",
                    commune: "COTONOU",
                    departement: "LITTORAL",
                    zone: "Zone B",
                    date_debut: "2025-01-12",
                    date_fin: "2025-01-17",
                    created_at: "2025-01-17 10:15:00",
                    file_url: "/storage/rapport2.docx",
                    statut: "Non Conforme"
                },
                {
                    id: 3,
                    nom: "RAPPORT MTN GODOMEY ABOMEY-CALAVI ATLANTIQUE",
                    client: "MTN",
                    arrondissement: "GODOMEY",
                    commune: "ABOMEY-CALAVI",
                    departement: "ATLANTIQUE",
                    zone: "Zone C",
                    date_debut: "2025-01-08",
                    date_fin: "2025-01-13",
                    created_at: "2025-01-13 16:45:00",
                    file_url: "/storage/rapport3.docx",
                    statut: "Conforme"
                },
                // Ajoutez plus de données de démo si nécessaire
            ];

            // Initialisation
            function init() {
                allRapports = demoRapports;
                filteredRapports = [...allRapports];
                populateFilters();
                renderTable();
                updateStats();
            }

            // Remplir les filtres
            function populateFilters() {
                const arrondissements = [...new Set(allRapports.map(r => r.arrondissement))];
                const select = $('#filterArrondissement');
                arrondissements.forEach(arr => {
                    select.append(`<option value="${arr}">${arr}</option>`);
                });
            }

            // Recherche et filtres
            function applyFilters() {
                const searchTerm = $('#searchInput').val().toLowerCase();
                const dateFilter = $('#filterDate').val();
                const arrFilter = $('#filterArrondissement').val();

                filteredRapports = allRapports.filter(rapport => {
                    const matchSearch = !searchTerm ||
                        rapport.nom.toLowerCase().includes(searchTerm) ||
                        rapport.arrondissement.toLowerCase().includes(searchTerm) ||
                        rapport.commune.toLowerCase().includes(searchTerm) ||
                        rapport.client.toLowerCase().includes(searchTerm);

                    const matchDate = !dateFilter ||
                        rapport.date_debut === dateFilter ||
                        rapport.date_fin === dateFilter;

                    const matchArr = !arrFilter || rapport.arrondissement === arrFilter;

                    return matchSearch && matchDate && matchArr;
                });

                currentPage = 1;
                renderTable();
                updateStats();
            }

            // Afficher le tableau
            function renderTable() {
                const start = (currentPage - 1) * itemsPerPage;
                const end = start + itemsPerPage;
                const pageRapports = filteredRapports.slice(start, end);

                const tbody = $('#rapportsTableBody');
                tbody.empty();

                if (pageRapports.length === 0) {
                    $('#loader').addClass('hidden');
                    $('#tableContainer').addClass('hidden');
                    $('#emptyState').removeClass('hidden');
                    $('#pagination').addClass('hidden');
                    return;
                }

                $('#loader').addClass('hidden');
                $('#tableContainer').removeClass('hidden');
                $('#emptyState').addClass('hidden');
                $('#pagination').removeClass('hidden');

                pageRapports.forEach(rapport => {
                    const statutBadge = rapport.statut === 'Conforme'
                        ? '<span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">✓ Conforme</span>'
                        : '<span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-medium">✗ Non Conforme</span>';

                    const row = `
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">${rapport.client}</div>
                                        <div class="text-sm text-gray-500">${rapport.zone}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 font-medium">${rapport.arrondissement}</div>
                                <div class="text-sm text-gray-500">${rapport.commune}, ${rapport.departement}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">${formatDate(rapport.date_debut)}</div>
                                <div class="text-sm text-gray-500">au ${formatDate(rapport.date_fin)}</div>
                            </td>
                            <td class="px-6 py-4">
                                ${statutBadge}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <button onclick="viewRapport(${rapport.id})" 
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Voir">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    <button onclick="downloadRapport('${rapport.file_url}', '${rapport.nom}')" 
                                        class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Télécharger">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                    </button>
                                  
                                </div>
                            </td>
                        </tr>
                    `;
                    tbody.append(row);
                });

                renderPagination();
            }

            // Pagination
            function renderPagination() {
                const totalPages = Math.ceil(filteredRapports.length / itemsPerPage);
                const buttons = $('#paginationButtons');
                buttons.empty();

                // Bouton précédent
                buttons.append(`
                    <button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}
                        class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition">
                        Précédent
                    </button>
                `);

                // Numéros de page
                for (let i = 1; i <= totalPages; i++) {
                    if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                        const active = i === currentPage ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50';
                        buttons.append(`
                            <button onclick="changePage(${i})" 
                                class="px-4 py-2 border border-gray-300 rounded-lg ${active} transition">
                                ${i}
                            </button>
                        `);
                    } else if (i === currentPage - 2 || i === currentPage + 2) {
                        buttons.append('<span class="px-2">...</span>');
                    }
                }

                // Bouton suivant
                buttons.append(`
                    <button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}
                        class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition">
                        Suivant
                    </button>
                `);

                // Mise à jour des stats
                const start = (currentPage - 1) * itemsPerPage + 1;
                const end = Math.min(start + itemsPerPage - 1, filteredRapports.length);
                $('#showingFrom').text(start);
                $('#showingTo').text(end);
                $('#totalItems').text(filteredRapports.length);
            }

            // Changer de page
            window.changePage = function (page) {
                const totalPages = Math.ceil(filteredRapports.length / itemsPerPage);
                if (page >= 1 && page <= totalPages) {
                    currentPage = page;
                    renderTable();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            };

            // Mettre à jour les statistiques
            function updateStats() {
                $('#totalRapports').text(filteredRapports.length);
            }

            // Formater la date
            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('fr-FR', { day: '2-digit', month: 'short', year: 'numeric' });
            }

            // Voir le rapport
            window.viewRapport = function (id) {
                const rapport = allRapports.find(r => r.id === id);
                if (!rapport) return;

                const content = `
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Client</label>
                                <p class="text-lg font-semibold text-gray-900">${rapport.client}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Zone</label>
                                <p class="text-lg font-semibold text-gray-900">${rapport.zone}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Arrondissement</label>
                                <p class="text-lg font-semibold text-gray-900">${rapport.arrondissement}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Commune</label>
                                <p class="text-lg font-semibold text-gray-900">${rapport.commune}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Département</label>
                                <p class="text-lg font-semibold text-gray-900">${rapport.departement}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Statut</label>
                                <p class="text-lg font-semibold ${rapport.statut === 'Conforme' ? 'text-green-600' : 'text-red-600'}">${rapport.statut}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Date début</label>
                                <p class="text-lg font-semibold text-gray-900">${formatDate(rapport.date_debut)}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Date fin</label>
                                <p class="text-lg font-semibold text-gray-900">${formatDate(rapport.date_fin)}</p>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-gray-200">
                            <button onclick="downloadRapport('${rapport.file_url}', '${rapport.nom}')" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl font-medium hover:shadow-lg transition">
                                📥 Télécharger le rapport
                            </button>
                        </div>
                    </div>
                `;

                $('#modalContent').html(content);
                $('#previewModal').removeClass('hidden');
            };

            // Télécharger le rapport
            window.downloadRapport = function (url, nom) {
                Toastify({
                    text: "📥 Téléchargement en cours...",
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                    duration: 2000
                }).showToast();

                // Simuler le téléchargement
                setTimeout(() => {
                    window.open(url, '_blank');
                }, 500);
            };

            // Supprimer le rapport
          

            // Exporter en Excel
            $('#exportExcel').click(function () {
                Toastify({
                    text: "📊 Export en cours...",
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                    duration: 2000
                }).showToast();
            });

            // Réinitialiser les filtres
            $('#resetFilters').click(function () {
                $('#searchInput').val('');
                $('#filterDate').val('');
                $('#filterArrondissement').val('');
                applyFilters();
            });

            // Fermer la modal
            $('#closeModal, #previewModal').click(function (e) {
                if (e.target === this) {
                    $('#previewModal').addClass('hidden');
                }
            });

            // Event listeners
            $('#searchInput').on('input', applyFilters);
            $('#filterDate').change(applyFilters);
            $('#filterArrondissement').change(applyFilters);

            // Initialiser
            setTimeout(() => {
                init();
            }, 500);
        });
    </script>
@endsection