
<?php

return [
    'code' => 'AST-ADM-01-B',

    'name' => 'Surat Pengantar Desa/Kelurahan ke Kecamatan',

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
            'instrument' => 'AST-ADM-01-A',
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

        'template' => 'AST-ADM-01-B',

        'filename' => 'AST-ADM-01-B-{village_code}',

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

        /*
         * Bagian yang dihasilkan untuk masing-masing aktor.
         */

        'parts' => [

            /*
            |--------------------------------------------------------------------------
            | Desa / Kelurahan
            |--------------------------------------------------------------------------
            */

            'A' => [
                'title' => 'Surat Keterangan Kepala Desa/Lurah',
                'template' => 'instruments/AST-ADM-01/A',
                'actor' => 'desa',

                'data_sources' => [
                    'village' => 'region_assignment.village',
                    'district' => 'region_assignment.district',
                    'candidate' => 'candidate',
                ],

                'fields' => [
                    'head_name' => [
                        'source' => 'village.head_name',
                        'readonly' => true,
                    ],
                    'head_position' => [
                        'source' => 'village.head_position',
                        'readonly' => true,
                    ],
                    'candidate_name' => [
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
                    'birth_place_date' => [
                        'source' => 'candidate.birth_place_date',
                        'readonly' => true,
                    ],
                    'gender' => [
                        'source' => 'candidate.gender',
                        'readonly' => true,
                    ],
                    'address' => [
                        'source' => 'candidate.address',
                        'readonly' => true,
                    ],
                ],

                'signatures' => [
                    [
                        'role' => 'preparer',
                        'label' => 'Petugas Penyusun',
                        'manual' => true,
                    ],
                    [
                        'role' => 'village_head',
                        'label' => 'Kepala Desa/Lurah',
                        'manual' => true,
                    ],
                ],
            ],

            'B' => [
                'title' => 'Surat Pengantar Desa/Kelurahan kepada Camat',
                'template' => 'instruments/AST-ADM-01/B',
                'actor' => 'desa',

                'fields' => [
                    'letter_number' => [
                        'source' => null,
                        'input' => 'manual',
                    ],
                    'village_name' => [
                        'source' => 'region_assignment.village.name',
                        'readonly' => true,
                    ],
                    'district_name' => [
                        'source' => 'region_assignment.district.name',
                        'readonly' => true,
                    ],
                    'date' => [
                        'source' => null,
                        'input' => 'manual',
                    ],
                    'destination' => [
                        'source' => 'region_assignment.district.head_title',
                        'readonly' => true,
                    ],
                ],

                'signatures' => [
                    [
                        'role' => 'village_administration',
                        'label' => 'Petugas Administrasi Desa/Kelurahan',
                        'manual' => true,
                    ],
                    [
                        'role' => 'village_head',
                        'label' => 'Kepala Desa/Lurah',
                        'manual' => true,
                    ],
                ],
            ],

            'C' => [
                'title' => 'Daftar Usulan Desa/Kelurahan',
                'template' => 'instruments/AST-ADM-01/C',
                'actor' => 'desa',

                'data_source' => 'proposed_candidates',

                'columns' => [
                    [
                        'key' => 'number',
                        'label' => 'No',
                    ],
                    [
                        'key' => 'name',
                        'label' => 'Nama',
                        'source' => 'candidate.name',
                    ],
                    [
                        'key' => 'nik',
                        'label' => 'NIK',
                        'source' => 'candidate.nik',
                    ],
                    [
                        'key' => 'no_kk',
                        'label' => 'No KK',
                        'source' => 'candidate.no_kk',
                    ],
                    [
                        'key' => 'village_name',
                        'label' => 'Desa/Kelurahan',
                        'source' => 'candidate.village_name',
                    ],
                    [
                        'key' => 'identification_result',
                        'label' => 'Hasil Identifikasi',
                        'default' => 'Layak Diusulkan',
                    ],
                    [
                        'key' => 'completeness',
                        'label' => 'Kelengkapan',
                        'input' => 'manual',
                    ],
                    [
                        'key' => 'notes',
                        'label' => 'Keterangan',
                        'input' => 'manual',
                    ],
                ],

                'signatures' => [
                    [
                        'role' => 'village_administration',
                        'label' => 'Petugas Administrasi',
                        'manual' => true,
                    ],
                    [
                        'role' => 'village_head',
                        'label' => 'Kepala Desa/Lurah',
                        'manual' => true,
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Kecamatan
            |--------------------------------------------------------------------------
            */

            'D' => [
                'title' => 'Surat Pengantar Camat kepada Dinas Sosial',
                'template' => 'instruments/AST-ADM-01/D',
                'actor' => 'kecamatan',

                'fields' => [
                    'letter_number' => [
                        'source' => null,
                        'input' => 'manual',
                    ],
                    'district_name' => [
                        'source' => 'region_assignment.district.name',
                        'readonly' => true,
                    ],
                    'date' => [
                        'source' => null,
                        'input' => 'manual',
                    ],
                    'destination' => [
                        'default' => 'Kepala Dinas Sosial Kabupaten Asahan di Kisaran',
                        'readonly' => true,
                    ],
                ],

                'signatures' => [
                    [
                        'role' => 'district_inspector',
                        'label' => 'Petugas Pemeriksa Kecamatan',
                        'manual' => true,
                    ],
                    [
                        'role' => 'district_head',
                        'label' => 'Camat',
                        'manual' => true,
                    ],
                ],
            ],

            'E' => [
                'title' => 'Daftar Konsolidasi Kecamatan',
                'template' => 'instruments/AST-ADM-01/E',
                'actor' => 'kecamatan',

                'data_source' => 'district_proposed_candidates',

                'columns' => [
                    [
                        'key' => 'number',
                        'label' => 'No',
                    ],
                    [
                        'key' => 'village_name',
                        'label' => 'Desa/Kel.',
                    ],
                    [
                        'key' => 'candidate_name',
                        'label' => 'Nama Calon KPM',
                    ],
                    [
                        'key' => 'nik',
                        'label' => 'NIK',
                    ],
                    [
                        'key' => 'no_kk',
                        'label' => 'No KK',
                    ],
                    [
                        'key' => 'proposal_date',
                        'label' => 'Tanggal Usulan',
                    ],
                    [
                        'key' => 'administrative_status',
                        'label' => 'Status Administrasi',
                        'options' => [
                            'lengkap',
                            'perbaikan',
                        ],
                    ],
                ],
            ],

            'F' => [
                'title' => 'Ceklis Administratif Kecamatan',
                'template' => 'instruments/AST-ADM-01/F',
                'actor' => 'kecamatan',

                'data_source' => 'district_document_checklist',

                'columns' => [
                    [
                        'key' => 'number',
                        'label' => 'No',
                    ],
                    [
                        'key' => 'document_name',
                        'label' => 'Dokumen',
                    ],
                    [
                        'key' => 'available',
                        'label' => 'Ada',
                        'type' => 'checkbox',
                    ],
                    [
                        'key' => 'readable',
                        'label' => 'Sah/Terbaca',
                        'type' => 'checkbox',
                    ],
                    [
                        'key' => 'identity_match',
                        'label' => 'Sesuai Identitas',
                        'type' => 'checkbox',
                    ],
                    [
                        'key' => 'correction_notes',
                        'label' => 'Catatan Koreksi',
                    ],
                ],

                'default_documents' => [
                    'Surat pengantar desa/kelurahan',
                    'Daftar usulan desa/kelurahan',
                ],
            ],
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
