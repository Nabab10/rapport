<div class="table-responsive px-5">
    <table class="table align-middle table-row-dashed fs-6 gy-5">
        <thead>
            <tr class="text-gray-400 fw-bold fs-7 text-uppercase">
                <th>Nom Original</th>
                <th>Nom du rapport</th>
                <th>Date de création</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody class="fw-semibold text-gray-700">
            @forelse ($arrondissement->rapports as $rapport)
                <tr>
                    <td class="text-dark fw-bold">{{ $rapport->original_name }}</td>
                    <td class="text-dark fw-bold">{{ $rapport->file_word }}</td>
                    <td>{{ $rapport->created_at->format('d M Y, H:i') }}</td>
                    <td class="text-end">
                        <a href="#" class="btn btn-light btn-sm" data-bs-toggle="dropdown">
                            Actions <i class="bi bi-chevron-down ms-1"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="{{ $rapport->download_url_word }}" class="dropdown-item" target="_blank">
                                Télécharger
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-5">Aucun rapport disponible</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
