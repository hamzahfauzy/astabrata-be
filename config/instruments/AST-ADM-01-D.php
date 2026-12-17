<?php

return [
    'code' => 'AST-ADM-01-D',
    'name' => 'Administrasi Pengusulan Calon KPM',
    'version' => '1.0',

    'submission_package' => [
        'code' => 'AST-ADM-01-DEF',
        'name' => 'Penerusan Usulan Kecamatan ke Dinas Sosial',

        'source_level' => 'kecamatan',
        'target_level' => 'dinas_sosial',

        'sections' => [
            'D',
            'E',
            'F',
        ],

        'source_submissions' => [
            'required' => true,
            'code' => 'AST-ADM-01-BC',
            'multiple' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Lifecycle
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Assignment
    |--------------------------------------------------------------------------
    */

    'assignment' => [
        'allowed_roles' => [
            'petugas_pemeriksa_kecamatan',
            'camat',
            'pejabat_ditugaskan',
        ],

        'verifier_roles' => [
            'camat',
            'pejabat_ditugaskan',
        ],

        'scope' => 'assigned_district',
    ],

    /*
    |--------------------------------------------------------------------------
    | Source Data
    |--------------------------------------------------------------------------
    */

    'sources' => [
        'village_submissions' => [
            'table' => 'submissions',
            'filter' => [
                'code' => 'AST-ADM-01-BC',
                'target_instance' => 'current_instance',
            ],
        ],

        'candidates' => [
            'table' => 'submission_candidates',
            'relation' => 'village_submissions',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Form
    |--------------------------------------------------------------------------
    */

    // 'form' => [
    //     'sections' => [

    //         /*
    //         |--------------------------------------------------------------------------
    //         | D. Surat Pengantar Camat
    //         |--------------------------------------------------------------------------
    //         */

    //         [
    //             'key' => 'cover_letter',
    //             'title' => 'D. Surat Pengantar Camat kepada Dinas Sosial',

    //             'fields' => [
    //                 [
    //                     'name' => 'letter_number',
    //                     'label' => 'Nomor',
    //                     'type' => 'text',
    //                     'required' => true,
    //                 ],
    //                 [
    //                     'name' => 'letter_nature',
    //                     'label' => 'Sifat',
    //                     'type' => 'text',
    //                     'defaultValue' => 'Biasa',
    //                     'readonly' => true,
    //                 ],
    //                 [
    //                     'name' => 'attachment_description',
    //                     'label' => 'Lampiran',
    //                     'type' => 'text',
    //                     'defaultValue' => 'Satu berkas',
    //                     'readonly' => true,
    //                 ],
    //                 [
    //                     'name' => 'subject',
    //                     'label' => 'Perihal',
    //                     'type' => 'text',
    //                     'defaultValue' => 'Penyampaian Usulan Calon KPM ASTABRATA',
    //                     'readonly' => true,
    //                 ],
    //                 [
    //                     'name' => 'recipient',
    //                     'label' => 'Tujuan',
    //                     'type' => 'text',
    //                     'defaultValue' => 'Yth. Kepala Dinas Sosial Kabupaten Asahan di Kisaran',
    //                     'readonly' => true,
    //                 ],
    //                 [
    //                     'name' => 'letter_date',
    //                     'label' => 'Tanggal',
    //                     'type' => 'date',
    //                     'required' => true,
    //                 ],
    //                 [
    //                     'name' => 'examiner_name',
    //                     'label' => 'Petugas Pemeriksa Kecamatan',
    //                     'type' => 'text',
    //                     'required' => true,
    //                 ],
    //                 [
    //                     'name' => 'examiner_nip',
    //                     'label' => 'NIP Petugas Pemeriksa',
    //                     'type' => 'text',
    //                 ],
    //                 [
    //                     'name' => 'examiner_position',
    //                     'label' => 'Jabatan Petugas Pemeriksa',
    //                     'type' => 'text',
    //                 ],
    //                 [
    //                     'name' => 'camat_name',
    //                     'label' => 'Nama Camat',
    //                     'type' => 'text',
    //                     'required' => true,
    //                 ],
    //                 [
    //                     'name' => 'camat_nip',
    //                     'label' => 'NIP Camat',
    //                     'type' => 'text',
    //                 ],
    //             ],
    //         ],

    //         /*
    //         |--------------------------------------------------------------------------
    //         | E. Daftar Konsolidasi Kecamatan
    //         |--------------------------------------------------------------------------
    //         */

    //         [
    //             'key' => 'consolidation_list',
    //             'title' => 'E. Daftar Konsolidasi Kecamatan',

    //             'source' => [
    //                 'type' => 'submission_candidates',
    //                 'relation' => 'village_submissions',
    //                 'readonly' => true,
    //             ],

    //             'fields' => [
    //                 [
    //                     'name' => 'village_name',
    //                     'label' => 'Desa/Kel.',
    //                     'type' => 'text',
    //                     'source' => 'candidate.village_name',
    //                     'readonly' => true,
    //                 ],
    //                 [
    //                     'name' => 'candidate_name',
    //                     'label' => 'Nama Calon KPM',
    //                     'type' => 'text',
    //                     'source' => 'candidate.name',
    //                     'readonly' => true,
    //                 ],
    //                 [
    //                     'name' => 'nik',
    //                     'label' => 'NIK',
    //                     'type' => 'text',
    //                     'source' => 'candidate.nik',
    //                     'readonly' => true,
    //                 ],
    //                 [
    //                     'name' => 'kk_number',
    //                     'label' => 'No KK',
    //                     'type' => 'text',
    //                     'source' => 'candidate.kk_number',
    //                     'readonly' => true,
    //                 ],
    //                 [
    //                     'name' => 'submitted_at',
    //                     'label' => 'Tanggal Usulan',
    //                     'type' => 'date',
    //                     'source' => 'submission.submitted_at',
    //                     'readonly' => true,
    //                 ],
    //                 [
    //                     'name' => 'administrative_status',
    //                     'label' => 'Status Administrasi',
    //                     'type' => 'select',
    //                     'required' => true,
    //                     'options' => [
    //                         [
    //                             'id' => 'complete',
    //                             'name' => 'Lengkap',
    //                         ],
    //                         [
    //                             'id' => 'revision',
    //                             'name' => 'Perbaikan',
    //                         ],
    //                     ],
    //                 ],
    //             ],
    //         ],

    //         /*
    //         |--------------------------------------------------------------------------
    //         | F. Ceklis Administratif Kecamatan
    //         |--------------------------------------------------------------------------
    //         */

    //         [
    //             'key' => 'administrative_checklist',
    //             'title' => 'F. Ceklis Administratif Kecamatan',

    //             'fields' => [
    //                 [
    //                     'name' => 'checklist',
    //                     'label' => 'Pemeriksaan Dokumen',
    //                     'type' => 'repeater',
    //                     'min_items' => 8,
    //                     'max_items' => 8,

    //                     'fields' => [
    //                         [
    //                             'name' => 'document_code',
    //                             'label' => 'Kode Dokumen',
    //                             'type' => 'text',
    //                             'readonly' => true,
    //                         ],
    //                         [
    //                             'name' => 'document_name',
    //                             'label' => 'Dokumen',
    //                             'type' => 'text',
    //                             'readonly' => true,
    //                         ],
    //                         [
    //                             'name' => 'available',
    //                             'label' => 'Ada',
    //                             'type' => 'checkbox',
    //                         ],
    //                         [
    //                             'name' => 'valid_readable',
    //                             'label' => 'Sah/Terbaca',
    //                             'type' => 'checkbox',
    //                         ],
    //                         [
    //                             'name' => 'identity_match',
    //                             'label' => 'Sesuai Identitas',
    //                             'type' => 'checkbox',
    //                         ],
    //                         [
    //                             'name' => 'correction_note',
    //                             'label' => 'Catatan Koreksi',
    //                             'type' => 'textarea',
    //                         ],
    //                     ],
    //                 ],

    //                 [
    //                     'name' => 'examination_result',
    //                     'label' => 'Hasil Pemeriksaan',
    //                     'type' => 'radio',
    //                     'required' => true,
    //                     'options' => [
    //                         [
    //                             'id' => 'complete_forwarded',
    //                             'name' => 'Lengkap dan Diteruskan',
    //                         ],
    //                         [
    //                             'id' => 'returned_for_revision',
    //                             'name' => 'Dikembalikan untuk Perbaikan',
    //                         ],
    //                     ],
    //                 ],

    //                 [
    //                     'name' => 'examination_notes',
    //                     'label' => 'Catatan Pemeriksaan',
    //                     'type' => 'textarea',
    //                 ],

    //                 [
    //                     'name' => 'deficiencies',
    //                     'label' => 'Daftar Kekurangan',
    //                     'type' => 'textarea',
    //                 ],

    //                 [
    //                     'name' => 'responsible_person',
    //                     'label' => 'Penanggung Jawab Perbaikan',
    //                     'type' => 'text',
    //                 ],

    //                 [
    //                     'name' => 'correction_deadline',
    //                     'label' => 'Tenggat Perbaikan',
    //                     'type' => 'date',
    //                 ],

    //                 [
    //                     'name' => 'examiner_name',
    //                     'label' => 'Petugas Pemeriksa Kecamatan',
    //                     'type' => 'text',
    //                     'required' => true,
    //                 ],

    //                 [
    //                     'name' => 'examiner_nip',
    //                     'label' => 'NIP Petugas Pemeriksa',
    //                     'type' => 'text',
    //                 ],

    //                 [
    //                     'name' => 'examiner_position',
    //                     'label' => 'Jabatan Petugas Pemeriksa',
    //                     'type' => 'text',
    //                 ],

    //                 [
    //                     'name' => 'approver_name',
    //                     'label' => 'Camat atau Pejabat yang Ditugaskan',
    //                     'type' => 'text',
    //                     'required' => true,
    //                 ],

    //                 [
    //                     'name' => 'approver_nip',
    //                     'label' => 'NIP',
    //                     'type' => 'text',
    //                 ],

    //                 [
    //                     'name' => 'approver_position',
    //                     'label' => 'Jabatan',
    //                     'type' => 'text',
    //                 ],
    //             ],
    //         ],
    //     ],
    // ],

    /*
    |--------------------------------------------------------------------------
    | Default Checklist
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'checklist' => [
            [
                'document_code' => 'AST-ADM-01-BC',
                'document_name' => 'Surat pengantar desa/kelurahan',
            ],
            [
                'document_code' => 'AST-ADM-01-C',
                'document_name' => 'Daftar usulan desa/kelurahan',
            ],
            [
                'document_code' => 'AST-ADM-01-A',
                'document_name' => 'Surat keterangan kepala desa/lurah',
            ],
            [
                'document_code' => 'AST-IDI-01',
                'document_name' => 'Matriks pencarian dan identifikasi awal',
            ],
            [
                'document_code' => 'AST-KSD-01',
                'document_name' => 'Surat pernyataan kesediaan',
            ],
            [
                'document_code' => 'AST-PPSE-01',
                'document_name' => 'Profil penerima manfaat PPSE',
            ],
            [
                'document_code' => 'IDENTITY',
                'document_name' => 'Salinan KTP dan KK',
            ],
            [
                'document_code' => 'SUPPORTING',
                'document_name' => 'Bukti pendukung lain yang relevan',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Rules
    |--------------------------------------------------------------------------
    */

    'rules' => [
        'basic_requirements' => [
            'all' => [
                'letter_number' => 'required',
                'letter_date' => 'required',
                'camat_name' => 'required',
                'examination_result' => 'required',
                'examiner_name' => 'required',
                'approver_name' => 'required',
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
        'template' => 'AST-ADM-01-D',
        'paper' => 'A4',
        'orientation' => 'portrait',
    ],

    /*
    |--------------------------------------------------------------------------
    | Control
    |--------------------------------------------------------------------------
    */

    'control' => [
        'require_source_submissions' => true,
        'require_all_candidates_checked' => true,
        'require_correction_details_when_revision' => true,
        'preserve_versions' => true,
    ],
];
