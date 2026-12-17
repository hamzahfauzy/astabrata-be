
<?php

return [

    'code' => 'AST-IDI-01',
    'name' => 'Matriks Pencarian dan Identifikasi Awal Sasaran KPM',
    'sop' => 'AST-SOP-01',
    'version' => 1,
    'description' => 'Instrumen pencarian dan identifikasi awal sasaran KPM.',
    'next_instrument' => 'AST-KSD-01',

    'form' => [

        'sections' => [

            /*
            |--------------------------------------------------------------------------
            | A. Identitas Calon KPM
            |--------------------------------------------------------------------------
            */

            [
                'key' => 'identity',
                'title' => 'Identitas KPM',
                'fields' => [
                    [
                        'name' => 'data_source_item_id',
                        'label' => '',
                        'type' => 'hidden',
                        'keyValue' => 'id',
                    ],

                    [
                        'name' => 'code',
                        'label' => 'Kode Instrumen',
                        'type' => 'text',
                        'defaultValue' => 'AST-IDI-01',
                        'attr' => [
                            'readonly' => true,
                            'required' => true,
                        ]
                    ],

                    [
                        'name' => 'name',
                        'label' => 'Nama Calon KPM',
                        'type' => 'text',
                        'attr' => [
                            'readonly' => true,
                            'required' => true,
                        ]
                    ],

                    [
                        'name' => 'nik',
                        'label' => 'NIK',
                        'type' => 'text',
                        'attr' => [
                            'readonly' => true,
                            'required' => true,
                        ]
                    ],

                    [
                        'name' => 'no_kk',
                        'label' => 'Nomor KK',
                        'type' => 'text',
                        'attr' => [
                            'readonly' => true,
                            'required' => true,
                        ]
                    ],

                    [
                        'name' => 'address',
                        'label' => 'Alamat',
                        'type' => 'textarea',
                        'attr' => [
                            'required' => true,
                        ]
                    ],

                    [
                        'name' => 'village_name',
                        'label' => 'Desa/Kelurahan',
                        'type' => 'text',
                        'attr' => [
                            'readonly' => true,
                            'required' => true,
                        ]
                    ],

                    [
                        'name' => 'region_name',
                        'label' => 'Kecamatan',
                        'type' => 'text',
                        'attr' => [
                            'readonly' => true,
                            'required' => true,
                        ]
                    ],

                    [
                        'name' => 'social_protection_program',
                        'label' => 'Program Perlindungan Sosial',
                        'type' => 'text',
                        'attr' => [
                            'required' => true,
                        ]
                    ],

                    [
                        'name' => 'identification_date',
                        'label' => 'Tanggal Identifikasi',
                        'type' => 'date',
                        'defaultValue' => date('Y-m-d'),
                        'required' => true,
                    ],

                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | B. Matriks Pencarian dan Identifikasi
            |--------------------------------------------------------------------------
            */

            [
                'key' => 'criteria',
                'title' => 'Matriks Pencarian dan Identifikasi Awal',
                'description' => 'Isi hasil verifikasi berdasarkan kondisi faktual dan sumber informasi yang dapat ditelusuri.',
                'layout' => 'matrix',
                'fields' => [

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 1
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_1',
                        'label' => 'Terdaftar dalam DTSEN',
                        'type' => 'radio',
                        'required' => true,
                        'group' => 'basic_requirement',

                        'indicator' => 'Identitas tercatat dan sesuai ketentuan sasaran',
                        'verification' => 'Pencocokan NIK/KK',
                        'source' => 'DTSEN atau data resmi',

                        'options' => [
                            [
                                'value' => 'memenuhi',
                                'label' => 'Memenuhi',
                            ],
                            [
                                'value' => 'tidak',
                                'label' => 'Tidak',
                            ],
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 2
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_2',
                        'label' => 'KPM program perlindungan sosial',
                        'type' => 'radio',
                        'required' => true,
                        'group' => 'basic_requirement',

                        'indicator' => 'Kepesertaan dapat diverifikasi',
                        'verification' => 'Pemeriksaan status',
                        'source' => 'SIKS-NG, DTSEN, atau data program',

                        'options' => [
                            [
                                'value' => 'memenuhi',
                                'label' => 'Memenuhi',
                            ],
                            [
                                'value' => 'tidak',
                                'label' => 'Tidak',
                            ],
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 3
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_3',
                        'label' => 'Berdomisili di Kabupaten Asahan',
                        'type' => 'radio',
                        'required' => true,
                        'group' => 'basic_requirement',

                        'indicator' => 'Domisili pada desa/kelurahan di Asahan',
                        'verification' => 'Pencocokan dan konfirmasi wilayah',
                        'source' => 'Data kependudukan atau desa',

                        'options' => [
                            [
                                'value' => 'memenuhi',
                                'label' => 'Memenuhi',
                            ],
                            [
                                'value' => 'tidak',
                                'label' => 'Tidak',
                            ],
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 4
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_4',
                        'label' => 'Memiliki usaha produktif',
                        'type' => 'radio',
                        'required' => true,
                        'group' => 'productive_potential',

                        'indicator' => 'Ada usaha yang sedang atau pernah dijalankan',
                        'verification' => 'Konfirmasi atau peninjauan',
                        'source' => 'Keterangan dan dokumentasi',

                        'options' => [
                            [
                                'value' => 'ada',
                                'label' => 'Ada',
                            ],
                            [
                                'value' => 'tidak',
                                'label' => 'Tidak',
                            ],
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 5
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_5',
                        'label' => 'Memiliki pekerjaan atau penghasilan',
                        'type' => 'radio',
                        'required' => true,
                        'group' => 'productive_potential',

                        'indicator' => 'Ada kegiatan kerja atau sumber penghasilan',
                        'verification' => 'Konfirmasi',
                        'source' => 'Keterangan atau bukti relevan',

                        'options' => [
                            [
                                'value' => 'ada',
                                'label' => 'Ada',
                            ],
                            [
                                'value' => 'tidak',
                                'label' => 'Tidak',
                            ],
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 6
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_6',
                        'label' => 'Memiliki keterampilan produktif',
                        'type' => 'radio',
                        'required' => true,
                        'group' => 'productive_potential',

                        'indicator' => 'Ada keterampilan untuk bekerja atau berusaha',
                        'verification' => 'Konfirmasi pengalaman',
                        'source' => 'Keterangan, sertifikat bila ada',

                        'options' => [
                            [
                                'value' => 'ada',
                                'label' => 'Ada',
                            ],
                            [
                                'value' => 'tidak',
                                'label' => 'Tidak',
                            ],
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 7
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_7',
                        'label' => 'Memiliki aset produktif',
                        'type' => 'radio',
                        'required' => true,
                        'group' => 'productive_potential',

                        'indicator' => 'Ada alat, lahan, ternak, atau sarana pendukung',
                        'verification' => 'Konfirmasi atau peninjauan',
                        'source' => 'Keterangan dan dokumentasi',

                        'options' => [
                            [
                                'value' => 'ada',
                                'label' => 'Ada',
                            ],
                            [
                                'value' => 'tidak',
                                'label' => 'Tidak',
                            ],
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 8
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_8',
                        'label' => 'Potensi penghasilan lainnya',
                        'type' => 'radio',
                        'required' => true,
                        'group' => 'productive_potential',

                        'indicator' => 'Ada peluang yang wajar dikembangkan',
                        'verification' => 'Konfirmasi kondisi peluang',
                        'source' => 'Informasi wilayah atau bukti',

                        'options' => [
                            [
                                'value' => 'ada',
                                'label' => 'Ada',
                            ],
                            [
                                'value' => 'tidak',
                                'label' => 'Tidak',
                            ],
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 9
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_9',
                        'label' => 'Kesimpulan potensi produktif',
                        'type' => 'text',
                        'group' => 'computed',

                        'indicator' => 'Indikasi layak didalami saat asesmen',
                        'verification' => 'Konsolidasi butir 4 sampai 8',
                        'source' => 'Matriks dan bukti',

                        'readonly' => true,
                        'computed' => true,

                        'options' => [
                            [
                                'value' => 'ada_potensi',
                                'label' => 'Ada Potensi',
                            ],
                            [
                                'value' => 'belum_teridentifikasi',
                                'label' => 'Belum Teridentifikasi',
                            ],
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | Kriteria 10
                    |--------------------------------------------------------------------------
                    */

                    [
                        'name' => 'criterion_10',
                        'label' => 'Bersedia mengikuti proses',
                        'type' => 'radio',
                        'required' => true,
                        'group' => 'basic_requirement',

                        'indicator' => 'Kesediaan mengikuti tahapan dan memberi informasi',
                        'verification' => 'Konfirmasi dan pernyataan',
                        'source' => 'AST-KSD-01',

                        'options' => [
                            [
                                'value' => 'memenuhi',
                                'label' => 'Memenuhi',
                            ],
                            [
                                'value' => 'tidak',
                                'label' => 'Tidak',
                            ],
                        ],
                    ],

                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | C. Kesimpulan Identifikasi
            |--------------------------------------------------------------------------
            */

            [
                'key' => 'conclusion',
                'title' => 'Kesimpulan Identifikasi',
                'fields' => [

                    [
                        'name' => 'identification_result',
                        'label' => 'Hasil Identifikasi',
                        'type' => 'radio',
                        'required' => true,
                        'readonly' => true,
                        'computed' => true,

                        'options' => [
                            [
                                'value' => 'layak_diusulkan',
                                'label' => 'Layak Diusulkan Mengikuti Proses ASTABRATA',
                            ],
                            [
                                'value' => 'belum_layak_diusulkan',
                                'label' => 'Belum Layak Diusulkan pada Periode Identifikasi',
                            ],
                        ],
                    ],

                    [
                        'name' => 'factual_reason',
                        'label' => 'Alasan atau Keterangan Faktual',
                        'type' => 'textarea',
                        'required' => true,
                        'placeholder' => 'Tuliskan alasan atau kondisi faktual hasil identifikasi.',
                    ],

                    [
                        'name' => 'follow_up',
                        'label' => 'Tindak Lanjut',
                        'type' => 'textarea',
                        'required' => true,
                        'placeholder' => 'Tuliskan tindak lanjut yang diperlukan.',
                    ],

                ],
            ],

        ],

    ],

    'rules' => [

        'basic_requirements' => [
            'all' => [
                'criterion_1' => 'memenuhi',
                'criterion_2' => 'memenuhi',
                'criterion_3' => 'memenuhi',
                'criterion_10' => 'memenuhi',
            ],
        ],

        'productive_potential' => [
            'any' => [
                'criterion_4' => 'ada',
                'criterion_5' => 'ada',
                'criterion_6' => 'ada',
                'criterion_7' => 'ada',
                'criterion_8' => 'ada',
            ],
        ],

        'computed' => [
            'criterion_9' => [
                'type' => 'any_match',
                'fields' => [
                    'criterion_4',
                    'criterion_5',
                    'criterion_6',
                    'criterion_7',
                    'criterion_8',
                ],
                'value' => 'ada',
                'true' => 'ada_potensi',
                'false' => 'belum_teridentifikasi',
            ],

            'identification_result' => [
                'type' => 'all_and_any',
                'all' => [
                    'criterion_1' => 'memenuhi',
                    'criterion_2' => 'memenuhi',
                    'criterion_3' => 'memenuhi',
                    'criterion_10' => 'memenuhi',
                ],
                'any' => [
                    'criterion_4' => 'ada',
                    'criterion_5' => 'ada',
                    'criterion_6' => 'ada',
                    'criterion_7' => 'ada',
                    'criterion_8' => 'ada',
                ],
                'true' => 'layak_diusulkan',
                'false' => 'belum_layak_diusulkan',
            ],
        ],

        // RESULTS HARUS SEJAJAR DENGAN COMPUTED
        'results' => [
            'eligible_next_stage' => [
                'property' => 'identification_result',
                'operator' => 'equals',
                'value' => 'layak_diusulkan',
                'true' => 1,
                'false' => 0,
            ],

            'has_productive_potential' => [
                'property' => 'criterion_9',
                'operator' => 'equals',
                'value' => 'ada_potensi',
                'true' => true,
                'false' => false,
            ],
        ],

    ],

    'lifecycle' => [

        'fill' => [
            'enabled' => true,
            'roles' => [
                'instances.village',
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
            'permissions' => ['instances.village'],
            'requires' => [
                'form_submitted',
            ],
        ],

        'upload' => [
            'enabled' => true,
            'required' => false,
            'permissions' => ['instances.village','instances.region'],
            'requires' => [
                'form_submitted',
            ],
            'allowed_mime_types' => [
                'application/pdf',
            ],
            'after_uploaded' => 'trigger_next_stage'
        ],

    ],

    'document' => [
        'enabled' => true,

        'template' => 'AST-IDI-01',

        'filename' => 'AST-IDI-01-{nik}',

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

        'header' => [
            'enabled' => true,
            'logo' => 'assets/images/logo-kabupaten.png',
            'title' => 'PEMERINTAH KABUPATEN ASAHAN',
            'subtitle' => 'PELAKSANAAN PROGRAM ASTABRATA',
        ],

        'footer' => [
            'enabled' => true,
            'page_number' => true,
        ],
    ],

];
