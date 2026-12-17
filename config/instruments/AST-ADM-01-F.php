
<?php

return [
    'code' => 'AST-ADM-01-F',
    'name' => 'Ceklis Administratif Kecamatan',
    'sop' => 'AST-SOP-02',
    // 'next_instrument' => 'AST-ADM-01-D',

    // Satu submission untuk satu kandidat.
    'target' => [
        'type' => 'candidate',
        'key' => 'candidate_id',
        'source' => 'candidates',
    ],

    'lifecycle' => [
        'fill' => [
            'enabled' => true,
            'roles' => [
                'instances.region',
            ],
        ],

        'submit' => [
            'enabled' => true,
            'requires' => [
                'all_required_fields_filled',
                'computed_fields_generated',
            ],
        ],

        'print' => [
            'enabled' => true,
            'permissions' => ['instances.region'],
            'requires' => [
                'form_submitted',
            ],
        ],

        'upload' => [
            'enabled' => true,
            'required' => false,
            'permissions' => ['instances.region'],
            'requires' => [
                'form_submitted',
            ],
            'allowed_mime_types' => [
                'application/pdf',
            ],
            // 'after_uploaded' => 'trigger_next_stage'
        ],
        
    ],

    'form' => [
        'sections' => [
            [
                'title' => 'Verifikasi Data Usulan',
                'fields' => [
                    [
                        'name' => 'surat_pengantar_desa',
                        'label' => 'Surat Pengantar Desa/Kelurahan',
                        'type' => 'checkbox',
                        'options' => [
                            ['label' => 'Ada', 'value' => 'Ada'],
                            ['label' => 'Sah/Terbaca', 'value' => 'Sah/Terbaca'],
                            ['label' => 'Sesuai Identitas','value' => 'Sesuai Identitas']
                        ],
                        'required' => false,
                    ],
                    [
                        'name' => 'daftar_usulan_desa',
                        'label' => 'Daftar Usulan Desa/Kelurahan',
                        'type' => 'checkbox',
                        'options' => [
                            ['label' => 'Ada', 'value' => 'Ada'],
                            ['label' => 'Sah/Terbaca', 'value' => 'Sah/Terbaca'],
                            ['label' => 'Sesuai Identitas','value' => 'Sesuai Identitas']
                        ],
                        'required' => false,
                    ],
                    [
                        'name' => 'surat_keterangan_kades',
                        'label' => 'Surat Keterangan Kepala Desa/Lurah',
                        'type' => 'checkbox',
                        'options' => [
                            ['label' => 'Ada', 'value' => 'Ada'],
                            ['label' => 'Sah/Terbaca', 'value' => 'Sah/Terbaca'],
                            ['label' => 'Sesuai Identitas','value' => 'Sesuai Identitas']
                        ],
                        'required' => false,
                    ],
                    [
                        'name' => 'ast_idi_01',
                        'label' => 'Instrumen AST-IDI-01',
                        'type' => 'checkbox',
                        'options' => [
                            ['label' => 'Ada', 'value' => 'Ada'],
                            ['label' => 'Sah/Terbaca', 'value' => 'Sah/Terbaca'],
                            ['label' => 'Sesuai Identitas','value' => 'Sesuai Identitas']
                        ],
                        'required' => false,
                    ],
                    [
                        'name' => 'ast_ksd_01',
                        'label' => 'Surat Pernyataan Kesediaan AST-KSD-01',
                        'type' => 'checkbox',
                        'options' => [
                            ['label' => 'Ada', 'value' => 'Ada'],
                            ['label' => 'Sah/Terbaca', 'value' => 'Sah/Terbaca'],
                            ['label' => 'Sesuai Identitas','value' => 'Sesuai Identitas']
                        ],
                        'required' => false,
                    ],
                    [
                        'name' => 'ast_ppse_01',
                        'label' => 'Profil KPM AST-PPSE-01',
                        'type' => 'checkbox',
                        'options' => [
                            ['label' => 'Ada', 'value' => 'Ada'],
                            ['label' => 'Sah/Terbaca', 'value' => 'Sah/Terbaca'],
                            ['label' => 'Sesuai Identitas','value' => 'Sesuai Identitas']
                        ],
                        'required' => false,
                    ],
                    [
                        'name' => 'ktp_kk',
                        'label' => 'Salinan KTP dan Kartu Keluarga',
                        'type' => 'checkbox',
                        'options' => [
                            ['label' => 'Ada', 'value' => 'Ada'],
                            ['label' => 'Sah/Terbaca', 'value' => 'Sah/Terbaca'],
                            ['label' => 'Sesuai Identitas','value' => 'Sesuai Identitas']
                        ],
                        'required' => false,
                    ],
                    [
                        'name' => 'bukti_pendukung',
                        'label' => 'Bukti Pendukung Lain yang Relevan',
                        'type' => 'checkbox',
                        'options' => [
                            ['label' => 'Ada', 'value' => 'Ada'],
                            ['label' => 'Sah/Terbaca', 'value' => 'Sah/Terbaca'],
                            ['label' => 'Sesuai Identitas','value' => 'Sesuai Identitas']
                        ],
                        'required' => false,
                    ],
                    [
                        'name' => 'result',
                        'label' => 'Hasil Pemeriksaan Administratif',
                        'type' => 'radio',
                        'options' => [
                            ['label' => 'Lengkap dan Diteruskan', 'value' => 'Lengkap dan Diteruskan'],
                            ['label' => 'Dikembalikan untuk Perbaikan', 'value' => 'Dikembalikan untuk Perbaikan']
                        ],
                        'required' => true,
                    ],
                    [
                        'name' => 'correction',
                        'label' => 'Daftar Kekurangan, Penanggung Jawab, dan Tenggat',
                        'type' => 'textarea',
                        'required' => false,
                    ],
                ],
            ],
        ],
    ],


    'rules' => [
        // 'results' => 'required',
    ],

    'document' => [
        'enabled' => true,

        'template' => 'AST-ADM-01-F',
        'paper' => 'A4',
        'orientation' => 'portrait',
    ],
];
