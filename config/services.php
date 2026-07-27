<?php

return [
    'ssea' => [
        'devise' => env('SSEA_DEVISE', 'FCFA'),
        'taux_tva' => env('SSEA_TAUX_TVA', 18),
        'entreprise_nom' => env('SSEA_ENTREPRISE_NOM', 'Smart Solar Energy Africa'),
        'entreprise_adresse' => env('SSEA_ENTREPRISE_ADRESSE'),
        'entreprise_tel' => env('SSEA_ENTREPRISE_TEL'),
        'entreprise_email' => env('SSEA_ENTREPRISE_EMAIL'),
    ],
];
