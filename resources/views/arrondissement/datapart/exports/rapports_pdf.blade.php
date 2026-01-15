<!DOCTYPE html>
<html>
<head>
    <title>Rapports - {{ $arrondissement->nom }}</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h3>Rapports - {{ $arrondissement->nom }}</h3>
    <table>
        <thead>
            <tr>
                <th>Nom Original</th>
                <th>Fichier Word</th>
                <th>Date de Création</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rapportsQuery as $rapport)
            <tr>
                <td>{{ $rapport->original_name }}</td>
                <td>{{ $rapport->file_word }}</td>
                <td>{{ $rapport->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
