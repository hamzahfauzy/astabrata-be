
<?php

return [
    'code' => 'AST-PPSE-01',
    'name' => 'Profil Penerima Manfaat PPSE',
    'description' => 'Profil sosial ekonomi dan usaha KPM ASTABRATA',
    'next_instrument' => 'AST-ADM-01-F',

    'sop' => [
        'AST-SOP-02',
        'AST-SOP-03',
    ],

    'version' => '1.0',

    /*
    |--------------------------------------------------------------------------
    | Lifecycle
    |--------------------------------------------------------------------------
    */

    'lifecycle' => [
        'fill' => [
            'enabled' => true,
            'mode' => 'form',
        ],

        'print' => [
            'enabled' => true,
            'permissions' => ['instances.companion'],
            'template' => 'AST-PPSE-01',
        ],

        'upload' => [
            'enabled' => true,
            'required' => false,
            'multiple' => true,
            'permissions' => ['instances.companion', 'instances.region'],
            'allowed_mimes' => [
                'application/pdf',
                'image/jpeg',
                'image/png',
            ],
            'after_uploaded' => 'trigger_next_stage'
        ],

        'verify' => [
            'enabled' => true,
            'required' => true,
        ],

        'submit' => [
            'enabled' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Assignment
    |--------------------------------------------------------------------------
    */

    'assignment' => [
        'allowed_roles' => [
            'pendamping',
            'petugas_verifikasi',
        ],

        'verifier_roles' => [
            'koordinator_astabrata',
            'pejabat_ditugaskan',
        ],

        'scope' => 'assigned_kpm',
    ],

    /*
    |--------------------------------------------------------------------------
    | Source Data
    |--------------------------------------------------------------------------
    */

    'sources' => [
        'kpm' => [
            'table' => 'kpm_cases',
            'fields' => [
                'name' => 'name',
                'nik' => 'nik',
                'kk_number' => 'kk_number',
                'program' => 'program_name',
                'phone' => 'phone',
                'address' => 'address',
                'village' => 'village_name',
                'district' => 'district_name',
            ],
        ],

        'registration' => [
            'table' => 'kpm_registrations',
            'fields' => [
                'register_number' => 'register_number',
                'registered_at' => 'registered_at',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Form
    |--------------------------------------------------------------------------
    */

    'form' => [
        'sections' => [
            [
                'key' => 'general',
                'title' => 'Data Umum',
                'type' => 'fields',
                'fields' => [
                    ['name' => 'profile[no_kk]', 'keyValue' => 'no_kk', 'label' => 'No. KK', 'type' => 'number', 'required' => true, 'attr' => ['wrapperClassName' => 'col col-6']],
                    ['name' => 'profile[nik]', 'keyValue' => 'nik', 'label' => 'NIK', 'type' => 'number', 'required' => true, 'attr' => ['wrapperClassName' => 'col col-6']],
                    ['name' => 'profile[name]', 'keyValue' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true, 'attr' => ['wrapperClassName' => 'col col-6']],
                    [
                        'name' => 'periods[phone]',
                        'label' => 'No. HP',
                        'type' => 'number',
                        'required' => true,
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'periods[program_type]',
                        'label' => 'Jenis Program',
                        'type' => 'text',
                        'required' => true,
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'periods[address]',
                        'keyValue' => 'address',
                        'label' => 'Alamat',
                        'type' => 'text',
                        'required' => true,
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'periods[region]',
                        'keyValue' => 'region_name',
                        'label' => 'Kecamatan',
                        'type' => 'text',
                        'required' => true,
                        'attr' => [
                            'readonly' => true,
                            'wrapperClassName' => 'col col-6',
                        ],
                    ],
                    [
                        'name' => 'periods[village]',
                        'keyValue' => 'village_name',
                        'label' => 'Desa / Kelurahan',
                        'type' => 'text',
                        'required' => true,
                        'attr' => [
                            'readonly' => true,
                            'wrapperClassName' => 'col col-6',
                        ],
                    ],
                    [
                        'name' => 'periods[education]',
                        'label' => 'Pendidikan Terakhir',
                        'type' => 'select',
                        'options' => [],
                        'ajax' => [
                            'response' => [
                                'value' => 'name',
                                'label' => 'name',
                            ],
                            'url' => '/master/educations/get',
                        ],
                        'required' => true,
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'periods[family_dependent_number]',
                        'label' => 'Jumlah Tanggungan dalam Keluarga',
                        'type' => 'number',
                        'required' => true,
                        'attr' => [
                            'min' => 0,
                            'wrapperClassName' => 'col col-6',
                        ],
                    ],
                    [
                        'name' => 'periods[social_assistance_type]',
                        'label' => 'Jenis Bansos yang Diterima dari Pemerintah dan Non Pemerintah',
                        'type' => 'text',
                        'required' => true,
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'periods[business_assistance_type]',
                        'label' => 'Jenis Bantuan Usaha yang pernah atau sedang diterima',
                        'type' => 'text',
                        'required' => true,
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'periods[has_bank_account]',
                        'label' => 'Memiliki Rekening Tabungan Bank Non Bansos',
                        'type' => 'select',
                        'defaultValue' => 'Tidak',
                        'options' => [
                            ['label' => 'Ya', 'value' => 'Ya'],
                            ['label' => 'Tidak', 'value' => 'Tidak'],
                        ],
                        'required' => true,
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'periods[bank_name]',
                        'label' => 'Nama Bank',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'd-none col col-6'],
                    ],
                    [
                        'name' => 'periods[bank_account_name]',
                        'label' => 'Nama Pemilik Rekening',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'd-none col col-6'],
                    ],
                    [
                        'name' => 'periods[bank_account_number]',
                        'label' => 'No. Rekening',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'd-none col col-6'],
                    ],
                ],
            ],

            [
                'key' => 'business',
                'title' => 'Data Usaha',
                'type' => 'fields',
                'fields' => [
                    [
                        'name' => 'business[is_active]',
                        'label' => 'Memiliki Usaha yang Berjalan',
                        'type' => 'select',
                        'defaultValue' => 'Ya',
                        'options' => [
                            ['label' => 'Ya', 'value' => 'Ya'],
                            ['label' => 'Tidak', 'value' => 'Tidak'],
                        ],
                        'required' => true,
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'business[cluster]',
                        'label' => 'Klaster Usaha',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[product]',
                        'label' => 'Produk Usaha',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[manager]',
                        'label' => 'Pengelola Usaha',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[is_location_in_home]',
                        'label' => 'Lokasi Usaha jadi Satu dengan Rumah',
                        'type' => 'select',
                        'options' => [
                            ['label' => 'Ya', 'value' => 'Ya'],
                            ['label' => 'Tidak', 'value' => 'Tidak'],
                        ],
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[address]',
                        'label' => 'Lokasi Usaha',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[village]',
                        'label' => 'Desa / Kelurahan',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[region]',
                        'label' => 'Kecamatan',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[regency]',
                        'label' => 'Kabupaten',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[province]',
                        'label' => 'Provinsi',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[start_month]',
                        'label' => 'Bulan dan Tahun mulai Usaha',
                        'type' => 'month',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[surface_area]',
                        'label' => 'Luas Area',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[building_area]',
                        'label' => 'Luas Bangunan',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[electricity]',
                        'label' => 'Daya Listrik',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[has_employee]',
                        'label' => 'Memiliki Karyawan yang Dibayar Rutin',
                        'type' => 'select',
                        'options' => [
                            ['label' => 'Ya', 'value' => 'Ya'],
                            ['label' => 'Tidak', 'value' => 'Tidak'],
                        ],
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[num_of_employee]',
                        'label' => 'Jumlah Pekerja',
                        'type' => 'number',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[daily_production]',
                        'label' => 'Kemampuan Produksi Harian',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                    [
                        'name' => 'business[legal]',
                        'label' => 'Izin / Sertifikat Usaha',
                        'type' => 'select',
                        'options' => [
                            [
                                'label' => 'Sudah Memiliki Izin',
                                'value' => 'Sudah Memiliki Izin',
                            ],
                            [
                                'label' => 'Tidak / Belum Memiliki Izin',
                                'value' => 'Tidak / Belum Memiliki Izin',
                            ],
                        ],
                        'attr' => ['wrapperClassName' => 'col col-6 business-section'],
                    ],
                ],
            ],

            [
                'key' => 'assessments',
                'title' => 'Asesmen Lapangan',
                'type' => 'fields',
                'fields' => [
                    [
                        'name' => 'assessments[assessment_person]',
                        'label' => 'Bertemu Dengan',
                        'type' => 'text',
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'assessments[geo_tag]',
                        'label' => 'Geotag',
                        'type' => 'geotag',
                        'btnName' => 'assesment_geo_tag',
                        'attr' => ['wrapperClassName' => 'col col-6'],
                    ],
                    [
                        'name' => 'assessments[address]',
                        'label' => 'Alamat',
                        'type' => 'textarea',
                    ],
                ],
            ],

            [
                'key' => 'purposes',
                'title' => 'Proposal dan Rencana Pengembangan',
                'type' => 'fields',
                'fields' => [
                    [
                        'name' => 'purposes[issue]',
                        'label' => 'Permasalahan',
                        'type' => 'textarea',
                    ],
                    [
                        'name' => 'purposes[goals]',
                        'label' => 'Tujuan Permohonan',
                        'type' => 'textarea',
                    ],
                    [
                        'name' => 'purposes[training_needs]',
                        'label' => 'Kebutuhan Pelatihan',
                        'type' => 'textarea',
                    ],
                ],
            ],

            [
                'key' => 'rab',
                'title' => 'Rencana Anggaran Biaya',
                'type' => 'component',
                'component' => 'rab',
                'fields' => []
            ],

            [
                'key' => 'income',
                'title' => 'Pendapatan Rumah Tangga',
                'type' => 'component',
                'component' => 'pendapatan',
                'fields' => [],
            ],

            [
                'key' => 'documents',
                'title' => 'Dokumentasi',
                'type' => 'fields',
                'fields' => [
                    [
                        'name' => 'documents[identity_card]',
                        'label' => 'KTP',
                        'type' => 'file',
                        'attr' => ['wrapperClassName' => 'col col-4'],
                    ],
                    [
                        'name' => 'documents[family_card]',
                        'label' => 'KK',
                        'type' => 'file',
                        'attr' => ['wrapperClassName' => 'col col-4'],
                    ],
                    [
                        'name' => 'documents[home_image]',
                        'label' => 'Rumah',
                        'type' => 'file',
                        'attr' => ['wrapperClassName' => 'col col-4'],
                    ],
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    'rules' => [
        'basic_requirements' => [
            'all' => [
                'name' => 'required',
                'nik' => 'required',
                'kk_number' => 'required',
                'verified_at' => 'required',
                'verification_result' => 'required',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Document
    |--------------------------------------------------------------------------
    */

    'document' => [
        'enabled' => true,
        'template' => 'AST-PPSE-01',
        'paper' => 'A4',
        'orientation' => 'portrait',
    ],

    /*
    |--------------------------------------------------------------------------
    | Operational Control
    |--------------------------------------------------------------------------
    */

    'control' => [
        'max_working_days' => 3,
        'count_from' => 'verified_at',
        'required_evidence' => [
            'profile',
            'identified_photo',
            'location',
            'date',
            'examiner',
        ],
        'preserve_versions' => true,
        'reverification_on_material_change' => true,
    ],
];
