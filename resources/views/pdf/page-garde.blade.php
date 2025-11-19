<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Garde - Rapport</title>
    <style>
        @page {
            margin: 0;
            size: A4;
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Calibri', Arial, sans-serif;
            width: 210mm;
            height: 297mm;
            position: relative;
            background-image: url('{{ public_path("storage/garde.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        .content {
            position: relative;
            z-index: 1;
            padding: 40mm 20mm;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
        }
        
        .title-container {
            width: 100%;
            background-color: #1F2C56;
            padding: 20px;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .title {
            color: #FFD700;
            font-size: 18pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.4;
            margin: 0;
        }
        
        .client {
            color: #0000FF;
            font-size: 22pt;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            margin: 40px 0;
        }
        
        .date {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            margin-top: 40px;
        }
        
        .info-table {
            width: 100%;
            margin-top: 60px;
            border-collapse: collapse;
        }
        
        .info-table td {
            padding: 8px;
            font-size: 11pt;
        }
        
        .info-table td:first-child {
            font-weight: bold;
            width: 40%;
        }
    </style>
</head>
<body>
    <div class="content">
        @php
            $arrondissement = $data['arrondissement'] ?? '';
            $commune = $data['commune'] ?? '';
            $departement = $data['departement'] ?? '';
            $client = $data['client'] ?? '';
            $dateDebut = $data['date_debut'] ?? date('Y-m-d');
            
            // Formater la date
            $dateObj = \DateTime::createFromFormat('Y-m-d', $dateDebut);
            $dateFormatee = $dateObj ? $dateObj->format('d/m/Y') : date('d/m/Y');
            
            // Mois et année en français
            setlocale(LC_TIME, 'fr_FR.UTF-8', 'fra');
            $moisAnnee = $dateObj ? strftime('%B %Y', $dateObj->getTimestamp()) : '';
        @endphp
        
        <div class="title-container">
            <h1 class="title">
                RAPPORT DE CAMPAGNE DE MESURES DE CONTRÔLES DE COUVERTURE 
                ET DE LA QUALITÉ DE SERVICE DE RÉSEAUX MOBILES POUR 
                {{ strtoupper($arrondissement) }} - {{ strtoupper($commune) }} ({{ strtoupper($departement) }})
            </h1>
        </div>
        
        <div class="client">
            {{ strtoupper($client) }}
        </div>
        
        <div class="date">
            {{ strtoupper($moisAnnee) }}
        </div>
        
        <table class="info-table">
            <tr>
                <td>CLIENT</td>
                <td>{{ strtoupper($data['client'] ?? '') }}</td>
            </tr>
            <tr>
                <td>ARRONDISSEMENT</td>
                <td>{{ strtoupper($data['arrondissement'] ?? '') }}</td>
            </tr>
            <tr>
                <td>COMMUNE</td>
                <td>{{ strtoupper($data['commune'] ?? '') }}</td>
            </tr>
            <tr>
                <td>DÉPARTEMENT</td>
                <td>{{ strtoupper($data['departement'] ?? '') }}</td>
            </tr>
            <tr>
                <td>PAYS</td>
                <td>{{ strtoupper($data['pays'] ?? '') }}</td>
            </tr>
            <tr>
                <td>TYPE DE ZONE</td>
                <td>{{ strtoupper($data['type_zone'] ?? '') }}</td>
            </tr>
            <tr>
                <td>DATE DÉBUT</td>
                <td>{{ $dateFormatee }}</td>
            </tr>
            <tr>
                <td>DATE FIN</td>
                <td>
                    @php
                        $dateFin = $data['date_fin'] ?? '';
                        $dateFinObj = $dateFin ? \DateTime::createFromFormat('Y-m-d', $dateFin) : null;
                        echo $dateFinObj ? $dateFinObj->format('d/m/Y') : '';
                    @endphp
                </td>
            </tr>
            <tr>
                <td>HEURE DÉBUT MATINÉE</td>
                <td>{{ $data['heure_debut_matine'] ?? '' }}</td>
            </tr>
            <tr>
                <td>HEURE FIN MATINÉE</td>
                <td>{{ $data['heure_fin_matine'] ?? '' }}</td>
            </tr>
            <tr>
                <td>HEURE DÉBUT SOIRÉE</td>
                <td>{{ $data['heure_debut_soiree'] ?? '' }}</td>
            </tr>
            <tr>
                <td>HEURE FIN SOIRÉE</td>
                <td>{{ $data['heure_fin_soiree'] ?? '' }}</td>
            </tr>
            <tr>
                <td>OBJET DE LA CAMPAGNE</td>
                <td>{{ $data['objet_campagne'] ?? '' }}</td>
            </tr>
            <tr>
                <td>OPÉRATEUR CONCERNÉ</td>
                <td>{{ strtoupper($data['operateur_concerne'] ?? '') }}</td>
            </tr>
            <tr>
                <td>DATE DES MESURES</td>
                <td>
                    @php
                        $dateMesures = $data['date_mesures'] ?? '';
                        $dateMesuresObj = $dateMesures ? \DateTime::createFromFormat('Y-m-d', $dateMesures) : null;
                        echo $dateMesuresObj ? $dateMesuresObj->format('d/m/Y') : '';
                    @endphp
                </td>
            </tr>
            <tr>
                <td>TRANCHE HORAIRE DES MESURES</td>
                <td>{{ $data['tranche_horaire_mesures'] ?? '' }}</td>
            </tr>
        </table>
    </div>
</body>
</html>

