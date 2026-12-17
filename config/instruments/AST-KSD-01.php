
<?php

return [
    'code' => 'AST-KSD-01',
    'name' => 'Surat Pernyataan Kesediaan Mengikuti Proses ASTABRATA',
    'sop' => [
        'AST-SOP-01',
        'AST-SOP-02',
    ],
    'next_instrument' => 'AST-ADM-01-A',

    'actor' => [
        'primary' => [
            'candidate',
            'desa',
        ],
        'fill_by' => 'manual',
    ],

    'timing' => [
        'trigger' => [
            'instrument' => 'AST-IDI-01',
            'property' => 'identification_result',
            'operator' => 'equals',
            'value' => 'layak_diusulkan',
        ],
        'deadline' => [
            'type' => 'same_day',
            'description' => 'Pada hari kesediaan diperoleh',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Lifecycle
    |--------------------------------------------------------------------------
    */

    'lifecycle' => [
        'fill' => [
            'enabled' => false,
            'mode' => 'manual',
        ],

        'submit' => [
            'enabled' => false,
        ],

        'print' => [
            'enabled' => true,
            'permissions' => ['instances.village'],
            'available_when' => 'created',
        ],

        'upload' => [
            'enabled' => true,
            'available_when' => 'printed',
            'required' => true,
            'permissions' => ['instances.village','instances.region'],
            'allowed_mime' => [
                'application/pdf',
                'image/jpeg',
                'image/png',
            ],
            'after_uploaded' => 'trigger_next_stage'
        ],

        'verify' => [
            'enabled' => true,
            'required' => true,
            'roles' => [
                'desa',
                'kecamatan',
                'dinsos',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Form Data
    |--------------------------------------------------------------------------
    | Tidak ada form input digital.
    | Data identitas diambil dari candidate.
    */

    /*
    |--------------------------------------------------------------------------
    | Data yang digunakan untuk menghasilkan PDF
    |--------------------------------------------------------------------------
    */

    'document' => [
        'enabled' => true,

        'template' => 'AST-KSD-01',

        'filename' => 'AST-KSD-01-{nik}',

        'paper' => [
            'size' => 'A4',
            'orientation' => 'portrait',
        ],

        'margin' => [
            'top' => 15,
            'right' => 15,
            'bottom' => 15,
            'left' => 15,
        ],

        'data_sources' => [
            'candidate' => [
                'name' => 'candidate.name',
                'nik' => 'candidate.nik',
                'no_kk' => 'candidate.no_kk',
                'address' => 'candidate.address',
                'village_name' => 'candidate.village_name',
                'district_name' => 'candidate.district_name',
            ],
        ],

        'fields' => [
            'name' => [
                'source' => 'candidate.name',
                'readonly' => true,
            ],
            'nik' => [
                'source' => 'candidate.nik',
                'readonly' => true,
            ],
            'no_kk' => [
                'source' => 'candidate.no_kk',
                'readonly' => true,
            ],
            'address' => [
                'source' => 'candidate.address',
                'readonly' => true,
            ],
            'village_name' => [
                'source' => 'candidate.village_name',
                'readonly' => true,
            ],
            'district_name' => [
                'source' => 'candidate.district_name',
                'readonly' => true,
            ],
        ],

        'signatures' => [
            [
                'role' => 'witness',
                'label' => 'Petugas ASTABRATA Desa/Kelurahan',
                'manual' => true,
            ],
            [
                'role' => 'declarant',
                'label' => 'Yang Membuat Pernyataan',
                'manual' => true,
                'stamp' => true,
            ],
        ],

        'header' => [
            'enabled' => false,
        ],

        'footer' => [
            'enabled' => true,
            'page_number' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Requirements
    |--------------------------------------------------------------------------
    */

    'upload_requirements' => [
        [
            'code' => 'signed_statement',
            'label' => 'Surat Pernyataan Kesediaan yang Ditandatangani',
            'required' => true,
            'multiple' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    'tracking' => [
        'fields' => [
            'willingness_status',
            'signed_at',
            'evidence_file_id',
        ],
    ],
];
