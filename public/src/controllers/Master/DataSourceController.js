
import { CrudController } from "../CrudController.js";
import view from "../../core/view.js";
import { apiUrl } from "../../config/env.js";

export default class DataSourceController extends CrudController {

    config = {
        baseUrl: '/master/data-sources',

        state: {
            data: [],
            meta: {
                from: 0,
                last_page: 0,
                page: 0,
                per_page: 20,
                to: 0,
                total: 0
            },
            endpoint: '/master/data-sources',
            query: {
                per_page: 20,
                page: 1,
                search: ''
            },
            loaded: false,
            isLoading: true
        },

        searchFields: ['name', 'version_code'],

        list: {
            title: 'Data Source',
            subtitle: 'Daftar sumber data',
            createLabel: 'Tambah Data Source',
            breadcrumbs: [],

            columns: [
                {
                    label: 'Nama Data Source',
                    key: 'name',
                    value: function(data, record) {
                        return `
                            <div>
                                <a href="/master/data-sources/${record.id}"
                                    class="text-decoration-none link-brand fw-bold"
                                    router-link>
                                    ${data}
                                </a>
                                <div class="text-muted small">
                                    Versi: ${record.version_code || '-'}
                                </div>
                            </div>
                        `;
                    }
                },
                {
                    label: 'Jenis Sumber',
                    key: 'source_type',
                    value: function(data) {
                        const isFile = data === 'FILE';

                        return `
                            <span class="badge rounded-pill px-3 py-2 border ${
                                isFile
                                    ? 'text-primary-emphasis bg-primary-subtle border-primary-subtle'
                                    : 'text-info-emphasis bg-info-subtle border-info-subtle'
                            }">
                                ${isFile ? 'File' : 'URL / API'}
                            </span>
                        `;
                    }
                },
                {
                    label: 'Status',
                    key: 'status',
                    value: function(data) {
                        const isActive = data === 'ACTIVE';

                        return `
                            <span class="badge rounded-pill px-3 py-2 border ${
                                isActive
                                    ? 'text-success-emphasis bg-success-subtle border-success-subtle'
                                    : 'text-danger-emphasis bg-danger-subtle border-danger-subtle'
                            }">
                                ${isActive ? 'Aktif' : 'Tidak Aktif'}
                            </span>
                        `;
                    }
                },
                {
                    label: 'Eksekusi Terakhir',
                    key: 'last_run_at',
                    value: function(data, record) {
                        if (!data) {
                            return '<span class="text-muted small">Belum pernah dijalankan</span>';
                        }

                        const status = record.last_run_status || '';
                        let badge = '';

                        if (status === 'SUCCESS') {
                            badge = '<span class="badge bg-success-subtle text-success-emphasis">Berhasil</span>';
                        } else if (status === 'FAILED') {
                            badge = '<span class="badge bg-danger-subtle text-danger-emphasis">Gagal</span>';
                        } else if (status === 'PROCESSING') {
                            badge = '<span class="badge bg-primary-subtle text-primary-emphasis">Diproses</span>';
                        } else if (status === 'PENDING') {
                            badge = '<span class="badge bg-warning-subtle text-warning-emphasis">Menunggu</span>';
                        } else {
                            badge = '<span class="badge bg-secondary-subtle text-secondary-emphasis">${status || '-'}</span>';
                        }

                        return `
                            <div class="small">
                                <div>${data}</div>
                                <div class="mt-1">${badge}</div>
                            </div>
                        `;
                    }
                },
                {
                    label: 'Total Eksekusi',
                    key: 'total_runs',
                    value: data => `
                        <span class="font-monospace">${Number(data || 0).toLocaleString('id-ID')}</span>
                    `
                }
            ],

            filters: [
                {
                    label: 'Jenis Sumber',
                    key: 'source_type',
                    type: 'select',
                    options: [
                        { label: 'Semua Jenis', value: '' },
                        { label: 'File', value: 'FILE' },
                        { label: 'URL / API', value: 'URL' }
                    ]
                },
                {
                    label: 'Status',
                    key: 'status',
                    type: 'select',
                    options: [
                        { label: 'Semua Status', value: '' },
                        { label: 'Aktif', value: 'ACTIVE' },
                        { label: 'Tidak Aktif', value: 'INACTIVE' }
                    ]
                }
            ],

            actions: [
                {
                    label: 'Detail',
                    type: 'link',
                    url: row => '/master/data-sources/' + row.id,
                    class: '',
                    permissions: ['data-sources.view']
                },
                {
                    label: 'Riwayat Eksekusi',
                    type: 'link',
                    url: row => '/master/data-sources/' + row.id + '/runs',
                    condition: (row) => row.last_run_at,
                    class: '',
                    permissions: ['data-sources.view']
                },
                {
                    label: 'Eksekusi',
                    type: 'button',
                    condition: (row) => !row.last_run_at,
                    class: 'execute-btn',
                    permissions: ['data-sources.view']
                },
                {
                    label: 'Edit',
                    type: 'link',
                    url: row => '/master/data-sources/' + row.id + '/edit',
                    class: '',
                    permissions: ['data-sources.edit']
                },
                // {
                //     label: 'Hapus',
                //     type: 'button',
                //     class: 'btn-delete text-danger',
                //     permissions: ['data-sources.delete']
                // }
            ],

            headerActions: [
                {
                    label: '<i class="bi bi-plus-lg me-2"></i> Tambah Data Source',
                    route: '/master/data-sources/create',
                    type: 'link',
                    class: 'btn btn-success rounded-0',
                    permissions: ['data-sources.create']
                }
            ]
        },

        create: {
            title: 'Tambah Data Source',
            subtitle: 'Konfigurasikan sumber data untuk proses integrasi ASTABRATA',

            breadcrumbs: [
                {
                    label: 'Data Source',
                    route: '/master/data-sources'
                }
            ],

            fields: [
                {
                    name: 'name',
                    label: 'Nama Data Source',
                    type: 'text',
                    placeholder: 'Contoh: Data DTSEN Kabupaten Asahan',
                    required: true
                },
                {
                    name: 'version_code',
                    label: 'Kode Versi',
                    type: 'text',
                    placeholder: 'Contoh: DTSEN-2026-V1',
                    required: true
                },
                {
                    name: 'source_type',
                    label: 'Jenis Sumber Data',
                    type: 'select',
                    options: [
                        { label: 'File (Excel / CSV)', value: 'FILE' },
                        { label: 'URL / API', value: 'URL' }
                    ],
                    required: true
                },

                // Konfigurasi FILE
                {
                    name: 'file',
                    label: 'File Sumber Data',
                    type: 'file',
                    accept: '.xlsx,.xls,.csv',
                    help: 'Format yang didukung: XLSX, XLS, dan CSV.'
                },

                // Konfigurasi URL
                {
                    name: 'source_url',
                    label: 'URL Sumber Data',
                    type: 'text',
                    placeholder: 'https://example.com/api/data',
                    help: 'Isi apabila jenis sumber data adalah URL.'
                },
                {
                    name: 'source_credentials',
                    label: 'Kredensial API (JSON)',
                    type: 'textarea',
                    placeholder: '{&#x22;type&#x22;:&#x22;bearer&#x22;,&#x22;token&#x22;:&#x22;YOUR_TOKEN&#x22;}',
                    help: 'Opsional. Simpan kredensial secara terenkripsi di backend.'
                },

                // Mapping kolom
                {
                    name: 'nik_key',
                    label: 'Mapping NIK',
                    type: 'text',
                    placeholder: 'nik',
                    required: true
                },
                {
                    name: 'no_kk_key',
                    label: 'Mapping Nomor KK',
                    type: 'text',
                    placeholder: 'no_kk',
                    required: true
                },
                {
                    name: 'name_key',
                    label: 'Mapping Nama',
                    type: 'text',
                    placeholder: 'nama',
                    required: true
                },
                {
                    name: 'region_key',
                    label: 'Mapping Kode Wilayah',
                    type: 'text',
                    placeholder: 'kode_wilayah',
                    required: true
                },
                {
                    name: 'village_key',
                    label: 'Mapping Kode Desa / Kelurahan',
                    type: 'text',
                    placeholder: 'kode_desa',
                    required: true
                },

                // Opsi tambahan
                {
                    name: 'source_options',
                    label: 'Opsi Sumber Data (JSON)',
                    type: 'textarea',
                    placeholder: '{}',
                    help: 'Konfigurasi tambahan seperti delimiter CSV atau response_data_path untuk API.'
                },
                {
                    name: 'status',
                    label: 'Status',
                    type: 'select',
                    options: [
                        { label: 'Aktif', value: 'ACTIVE' },
                        { label: 'Tidak Aktif', value: 'INACTIVE' }
                    ],
                    required: true,
                    defaultValue: 'INACTIVE'
                }
            ]
        },

        edit: {
            title: 'Edit Data Source',
            subtitle: 'Ubah konfigurasi sumber data ASTABRATA',

            breadcrumbs: [
                {
                    label: 'Data Source',
                    route: '/master/data-sources'
                }
            ],

            fields: [
                {
                    name: 'name',
                    label: 'Nama Data Source',
                    type: 'text',
                    required: true
                },
                {
                    name: 'version_code',
                    label: 'Kode Versi',
                    type: 'text',
                    required: true
                },
                {
                    name: 'source_type',
                    label: 'Jenis Sumber Data',
                    type: 'select',
                    options: [
                        { label: 'File (Excel / CSV)', value: 'FILE' },
                        { label: 'URL / API', value: 'URL' }
                    ],
                    required: true
                },

                {
                    name: 'file',
                    label: 'Ganti File Sumber Data',
                    type: 'file',
                    accept: '.xlsx,.xls,.csv',
                    help: 'Kosongkan jika tidak ingin mengganti file.'
                },
                {
                    name: 'source_url',
                    label: 'URL Sumber Data',
                    type: 'text',
                    placeholder: 'https://example.com/api/data'
                },
                {
                    name: 'source_credentials',
                    label: 'Kredensial API (JSON)',
                    type: 'textarea',
                    placeholder: 'Kosongkan jika tidak ingin mengganti kredensial.',
                    help: 'Jangan tampilkan kredensial yang tersimpan dari backend.'
                },

                {
                    name: 'nik_key',
                    label: 'Mapping NIK',
                    type: 'text',
                    required: true
                },
                {
                    name: 'no_kk_key',
                    label: 'Mapping Nomor KK',
                    type: 'text',
                    required: true
                },
                {
                    name: 'name_key',
                    label: 'Mapping Nama',
                    type: 'text',
                    required: true
                },
                {
                    name: 'region_key',
                    label: 'Mapping Kode Wilayah',
                    type: 'text',
                    required: true
                },
                {
                    name: 'village_key',
                    label: 'Mapping Kode Desa / Kelurahan',
                    type: 'text',
                    required: true
                },
                {
                    name: 'source_options',
                    label: 'Opsi Sumber Data (JSON)',
                    type: 'textarea',
                    placeholder: '{}'
                },
                {
                    name: 'status',
                    label: 'Status',
                    type: 'select',
                    options: [
                        { label: 'Aktif', value: 'ACTIVE' },
                        { label: 'Tidak Aktif', value: 'INACTIVE' }
                    ],
                    required: true
                }
            ]
        },
        view: {
            breadcrumbs: [
                {
                    label: 'Data Source',
                    route: '/master/data-sources'
                }
            ],

            title: 'Detail Data Source',
            subtitle: 'Informasi konfigurasi dan sumber data ASTABRATA',

            fields: [
                {
                    label: 'Nama Data Source',
                    key: 'name',
                },
                {
                    label: 'Kode Versi',
                    key: 'version_code'
                },
                {
                    label: 'Jenis Sumber',
                    key: 'source_type',
                    value: function(data) {
                        return data === 'FILE' ? 'File (Excel / CSV)' : 'URL / API';
                    }
                },
                {
                    label: 'Nama File',
                    key: 'file_name',
                    value: function(data, record) {
                        const token = localStorage.getItem('token')
                        return record.source_type === 'FILE' ? `
                            <div>
                                <a href="${apiUrl}/master/data-sources/${record.id}/download-source?auth_key=${token}"
                                    class="text-decoration-none link-brand fw-bold"
                                    target="_blank">
                                    ${data}
                                </a>
                            </div>
                        ` : '-';
                    }
                },
                {
                    label: 'URL Sumber',
                    key: 'source_url',
                    value: data => data || '-'
                },
                {
                    label: 'Mapping NIK',
                    key: 'nik_key'
                },
                {
                    label: 'Mapping Nomor KK',
                    key: 'no_kk_key'
                },
                {
                    label: 'Mapping Nama',
                    key: 'name_key'
                },
                {
                    label: 'Mapping Kode Wilayah',
                    key: 'region_key'
                },
                {
                    label: 'Mapping Kode Desa / Kelurahan',
                    key: 'village_key'
                },
                {
                    label: 'Opsi Sumber Data',
                    key: 'source_options',
                    value: function(data) {
                        if (!data) return '-';

                        try {
                            const options = typeof data === 'string'
                                ? JSON.parse(data)
                                : data;

                            return `
                                <pre class="bg-body-tertiary p-3 rounded small mb-0">
        ${JSON.stringify(options, null, 2)}
                                </pre>
                            `;
                        } catch (error) {
                            return data;
                        }
                    }
                },
                {
                    label: 'Status',
                    key: 'status',
                    value: function(data) {
                        const active = data === 'ACTIVE';

                        return `
                            <span class="badge rounded-pill px-3 py-2 ${
                                active
                                    ? 'bg-success-subtle text-success-emphasis'
                                    : 'bg-danger-subtle text-danger-emphasis'
                            }">
                                ${active ? 'Aktif' : 'Tidak Aktif'}
                            </span>
                        `;
                    }
                },
                {
                    label: 'Dibuat Pada',
                    key: 'created_at',
                    value: data => data || '-'
                },
                {
                    label: 'Diperbarui Pada',
                    key: 'updated_at',
                    value: data => data || '-'
                }
            ]
        },
    };

    async index(ctx){
    
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.success = ctx.flash("success");
        }

        ctx.onMounted(() => {

            if(!ctx.state.loaded) {
                ctx.state.loaded = true;
                this.loadData(ctx);
            }

            ctx.on('#searchForm', 'submit', e => {
                e.preventDefault()

                const search = document.querySelector('input[name=search]').value

                ctx.redirect(ctx.state.endpoint + '/?search=' + search)

                return false;
            })

            ctx.on('.btn-delete', 'click', e => {
                const el = e.currentTarget
                const id = el.dataset.rowid
                
                Swal.fire({
                    title: "Apakah kamu yakin akan menghapus data ini?",
                    text: "Tindakan ini tidak bisa dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                }).then(async (result) => {
                /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed)
                    {
                        await ctx.http.delete(ctx.state.endpoint + '/' + id)
                        Swal.fire("Data berhasil dihapus!", "", "success");
                        this.loadData(ctx)
                    }
                });
            })

            ctx.on('.execute-btn', 'click', e => {
                const el = e.currentTarget
                const id = el.dataset.rowid
                
                Swal.fire({
                    title: "Apakah kamu yakin akan mengeksekusi data ini?",
                    text: "Tindakan ini tidak bisa dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                }).then(async (result) => {
                /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed)
                    {
                        await ctx.http.post(ctx.state.endpoint + '/' + id + '/run')
                        Swal.fire("Data berhasil dieksekusi!", "", "success");
                        this.loadData(ctx)
                    }
                });
            })
        })

        return await view.render('crud/index', {
            ...ctx.state, 
            baseUrl: this.config.baseUrl, 
            list: this.config.list
        })

    }
}
