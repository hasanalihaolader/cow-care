<?php

return [
    'photo_disk' => env('COW_PHOTO_DISK', 'public'),

    'breeds' => ['Friesian', 'Deshi', 'Jersey', 'Sahiwal', 'Sindhi', 'Red Chittagong', 'Pabna', 'Cross-bred', 'Other'],

    'health_types' => ['deworming', 'vaccination', 'disease', 'treatment', 'checkup'],

    'vaccine_diseases' => [
        'fmd' => 'FMD (kurarog)',
        'lsd' => 'Lumpy skin disease (LSD)',
        'anthrax' => 'Anthrax',
        'black_quarter' => 'Black quarter',
        'hs' => 'Haemorrhagic septicaemia',
        'brucellosis' => 'Brucellosis',
        'other' => 'Other',
    ],

    'teeth_stages' => [
        ['permanent' => 0, 'worn' => false, 'label' => 'Milk teeth only', 'min' => 0, 'max' => 1.5, 'months' => 12],
        ['permanent' => 2, 'worn' => false, 'label' => '2 permanent teeth', 'min' => 1.5, 'max' => 2.5, 'months' => 24],
        ['permanent' => 4, 'worn' => false, 'label' => '4 permanent teeth', 'min' => 2.5, 'max' => 3.5, 'months' => 36],
        ['permanent' => 6, 'worn' => false, 'label' => '6 permanent teeth', 'min' => 3.5, 'max' => 4.5, 'months' => 48],
        ['permanent' => 8, 'worn' => false, 'label' => '8 permanent teeth (full mouth)', 'min' => 4.5, 'max' => 5.5, 'months' => 60],
        ['permanent' => 8, 'worn' => true, 'label' => 'Worn down teeth (old)', 'min' => 6, 'max' => null, 'months' => 84],
    ],

    'deworming_interval_months' => 4,

    'due_soon_days' => 14,
];
