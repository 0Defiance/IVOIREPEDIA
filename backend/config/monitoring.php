<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Surveillance de la production (docs/DEPLOIEMENT.md §8.8)
    |--------------------------------------------------------------------------
    |
    | Cinq signaux qui doivent se voir sans SSH : la tâche planifiée qui se
    | tait, le contrôle des sources qui a plus d'une semaine, les erreurs 500
    | répétées, l'espace libre sous son plancher et la base au-dessus de son
    | plafond. Le panneau les montre ; ce réglage décide s'ils partent aussi
    | par courriel.
    |
    | Sans destinataire, les alertes restent dans `laravel.log`. Le
    | destinataire par défaut est celui de la sauvegarde : une seule adresse
    | à tenir à jour pour les deux surveillances.
    |
    */

    'to' => env('MONITORING_ALERT_EMAIL', env('BACKUP_ALERT_EMAIL')),

    // Secondes entre deux alertes du même sujet (24 h).
    'cooldown' => (int) env('MONITORING_ALERT_COOLDOWN', 86400),

    /*
    | Espace disque et taille de la base : affichés sur `/admin`, et envoyés
    | par courriel sous les mêmes seuils (`MonitoringAlerts`).
    |
    | Un disque plein arrête d'abord les dumps, puis les sessions. Le plancher
    | de 512 Mo laisse de la place pour un dump, un déploiement et quelques
    | journaux. Un seuil à 0 désactive l'avertissement.
    |
    */

    'storage' => [
        'disk_floor' => (int) env('MONITORING_DISK_FLOOR', 512 * 1024 * 1024),
        'database_max' => (int) env('MONITORING_DATABASE_MAX', 1024 * 1024 * 1024),
    ],

    // Erreurs 500 dans l'heure au-delà desquelles une alerte part.
    'errors' => [
        'threshold' => (int) env('MONITORING_ERROR_THRESHOLD', 5),
    ],

];
