<?php

namespace App\Services;

class IndicateurService
{
    /**
     * Retourne la liste des définitions fixes.
     */
    public static function getDefinitions(): array
    {
        return [
            'Niveau du signal reçu en 2G',
            'Niveau du signal reçu en 3G',
            'Niveau du signal reçu en 4G',
            'Rapport du nombre d’appels établis et maintenus pendant 2 minutes sur le nombre total de tentatives d’appels',
            'Rapport du nombre de tentatives d’appels bloqués sur le nombre total de tentatives d’appels',
            'Rapport du nombre d’appels interrompus sur le nombre total d’appels établis',
            'Note moyenne d’appréciation de la qualité d’écoute',
            'Rapport du nombre de SMS envoyés et reçus avec succès en moins de 6 secondes sur le nombre total de SMS envoyés',
            'Rapport du nombre de pages web affichées sur le nombre total de tentatives',
            'Rapport de la somme des délais de connexions établies sur le nombre total de tentatives de connexion de données',
            'Rapport du nombre d’échecs de demandes d’affichage d’une page web sur le nombre total de tentatives',
            'Volume de données écoulé par unité de temps pour un nombre de sessions',
            'Volume de données écoulé par unité de temps pour un nombre de sessions en Downlink',
            'Volume de données écoulé par unité de temps pour un nombre de sessions en Uplink',
            'Rapport du nombre d’échecs de chargement ou de téléchargement d’un fichier FTP sur le nombre total de tentatives',
            'Rapport du nombre d’échecs de demandes d’affichage d’une page web sur le nombre total de tentatives',
            'Rapport du nombre de connexions coupées sur le nombre total de connexions établies',
            'Volume de données écoulé par unité de temps pour un nombre de sessions en Downlink',
            'Volume de données écoulé par unité de temps pour un nombre de sessions en Uplink',
        ];
    }

    /**
     * Retourne la liste des seuils TCG pour chaque zone.
     */
    public static function getTcgZones(): array
    {
        return [
            'ZONE 1' => [
                '> -87 dBm, Tcg ≥ 90%',
                '> -85 dBm, Tcg ≥ 90%',
                '> -90 dBm, Tcg ≥ 90%',
                '≥ 99%',
                '< 1%',
                '< 1%',
                '≥ 2,8',
                '99%',
                '≥ 96%',
                '< 10 s',
                '< 3%',
                '≥ 1 Mbps',
                '≥ 2 Mbps',
                '≥ 1 Mbps',
                '< 3%',
                '< 3%',
                '≤ 3%',
                '> 5 Mbps',
                '> 2 Mbps',
            ],
            'ZONE 2' => [
                '> -87 dBm, Tcg ≥ 90%',
                '> -85 dBm, Tcg ≥ 90%',
                '> -90 dBm, Tcg ≥ 90%',
                '≥ 99%',
                '< 1%',
                '< 1%',
                '≥ 2,8',
                '99%',
                '≥ 95%',
                '< 15 s',
                '< 3%',
                '≥ 384 kbps',
                '≥ 384 kbps',
                '≥ 144 kbps',
                '< 3%',
                '< 3%',
                '< 3%',
                '> 5 Mbps',
                '> 2 Mbps',
            ],
            'ZONE 3' => [
                '> -87 dBm, Tcg ≥ 90%',
                '> -85 dBm, Tcg ≥ 90%',
                '> -90 dBm, Tcg ≥ 90%',
                '≥ 95%',
                '< 5%',
                '< 5%',
                '≥ 2,8',
                '99%',
                '≥ 95%',
                '< 20 s',
                '< 5%',
                '≥ 384 kbps',
                '≥ 384 kbps',
                '≥ 100 kbps',
                '< 3%',
                '< 3%',
                '< 3%',
                '> 5 Mbps',
                '> 2 Mbps',
            ],
        ];
    }

    /**
     * Retourne les lignes fixes (structure principale).
     */
    public static function getRowsFixed(): array
    {
        return [
            ['Couverture Radio 2G', ['RxLev']],
            ['Couverture Radio 3G', ['RSCP']],
            ['Couverture Radio 4G', ['RSRP']],
            [
                'Voix',
                ['Taux de communications réussies', 'Taux de blocage des appels', 'Taux de coupure des appels', 'MOS : Note requise']
            ],
            ['SMS', ['Taux de succès d’envoi et de réception des SMS dans un délai < 6 s']],
            [
                'Service Data 3G HTTP',
                ['Taux de connexion réussie à internet', 'Durée moyenne d’établissement d’une connexion internet', 'Taux d’échec de connexion à internet', 'Débit moyen de transmission de données sur internet']
            ],
            [
                'Service Data 3G FTP',
                ['Débit de téléchargement de données DL-3G', 'Débit de chargement de données UL-3G', 'Taux d’échec de connexion FTP']
            ],
            [
                'Service Data 4G',
                ['Taux d’échec de connexion à internet', 'Taux de coupure de connexion internet', 'Débit de téléchargement de données DL-4G', 'Débit de chargement de données UL-4G']
            ],
        ];
    }

    /**
     * Retourne les TCG (seuils) pour une zone donnée.
     */
    public static function getTcgByZone(string $zone): ?array
    {
        $zone = strtoupper(trim($zone));
        $zones = self::getTcgZones();

        return $zones[$zone] ?? null;
    }

    /**
     * Retourne toutes les données regroupées pour une zone donnée.
     */
    public static function getDataForZone(string $zone): ?array
    {
        $tcg = self::getTcgByZone($zone);

        if (!$tcg) {
            return null;
        }

        return [
            'definitions' => self::getDefinitions(),
            'tcg' => $tcg,
            'rowsFixed' => self::getRowsFixed(),
            'zone' => strtoupper(trim($zone)),
        ];
    }
}
