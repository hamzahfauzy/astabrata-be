
<?php

return [
    'code' => 'AST-ADM-01-A',

    'name' => 'Administrasi Desa/Kelurahan Pengusulan Calon KPM',

    'sop' => [
        'AST-SOP-02',
    ],

    'actor' => [
        'primary' => [
            'desa',
            'kecamatan',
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
            'value' => 2,
            'unit' => 'working_days',
            'start_when' => 'village_documents_complete',
            'description' => 'Maksimal 2 hari kerja setelah berkas desa/kelurahan lengkap',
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
            'available_when' => 'created',
        ],

        'upload' => [
            'enabled' => true,
            'available_when' => 'printed',
            'required' => true,
            'allowed_mime' => [
                'application/pdf',
                'image/jpeg',
                'image/png',
            ],
        ],

        'verify' => [
            'enabled' => true,
            'required' => true,
            'roles' => [
                'kecamatan',
                'dinsos',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Digital Form
    |--------------------------------------------------------------------------
    */

    'form' => [
        'enabled' => false,
        'mode' => 'manual',
        'sections' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Document
    |--------------------------------------------------------------------------
    */

    'document' => [
        'enabled' => true,

        'template' => 'AST-ADM-01-A',

        'filename' => 'AST-ADM-01-A-{village_code}',

        'paper' => [
            'size' => 'A4',
            'orientation' => 'portrait',
        ],

        'margin' => [
            'top' => 6,
            'right' => 6,
            'bottom' => 6,
            'left' => 6,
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

        'village' => [
            [
                'code' => 'village_certificate',
                'label' => 'Surat Keterangan Kepala Desa/Lurah',
                'part' => 'A',
                'required' => true,
            ],
            [
                'code' => 'village_cover_letter',
                'label' => 'Surat Pengantar Desa/Kelurahan kepada Camat',
                'part' => 'B',
                'required' => true,
            ],
            [
                'code' => 'village_proposal_list',
                'label' => 'Daftar Usulan Desa/Kelurahan',
                'part' => 'C',
                'required' => true,
            ],
        ],

        'district' => [
            [
                'code' => 'district_cover_letter',
                'label' => 'Surat Pengantar Camat kepada Dinas Sosial',
                'part' => 'D',
                'required' => true,
            ],
            [
                'code' => 'district_consolidation_list',
                'label' => 'Daftar Konsolidasi Kecamatan',
                'part' => 'E',
                'required' => true,
            ],
            [
                'code' => 'district_checklist',
                'label' => 'Ceklis Administratif Kecamatan',
                'part' => 'F',
                'required' => true,
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Dashboard Tracking
    |--------------------------------------------------------------------------
    */

    'tracking' => [
        'fields' => [
            'submitted_at',
            'proposal_count',
            'district_review_result',
            'district_reviewed_at',
            'correction_notes',
        ],
    ],
];
