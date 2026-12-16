import view from "../../core/view.js";
import { CrudController } from "../CrudController.js";

export default class DataSourceItemController extends CrudController {

    config = {
        baseUrl: '/master/data-source-items',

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
            endpoint: '/master/data-source-items',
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
            title: 'Daftar KPM',
            subtitle: 'Daftar KPM',
            createLabel: 'Tambah Data KPM',
            breadcrumbs: [],

            columns: [
                {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/master/data-source-items/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                {label: 'Nama', key: 'name', value: (data, row) => '<a href="/master/data-source-items/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                {label: 'Kecamatan', key: 'region_name'},
                {label: 'Desa / Kelurahan', key: 'village_name'},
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
                    url: row => '/master/data-source-items/' + row.id,
                    class: '',
                    permissions: ['data-source-items.show']
                },
            ],

            headerActions: []
        },

        view: {
            breadcrumbs: [
                {
                    label: 'Daftar KPM',
                    route: '/master/data-source-items'
                }
            ],

            title: 'Detail KPM',
            subtitle: 'Detail Data KPM berdasarkan sumber data',

            fields: [
                { label: 'NIK', key: 'nik' },
                { label: 'No. KK', key: 'no_kk' },
                { label: 'Nama', key: 'name' },
                { label: 'Kecamatan', key: 'region_name' },
                { label: 'Desa / Kelurahan', key: 'village_name' },
                {label: 'Alamat', key: 'address'},
            ]
        },
    };

    async show(ctx){
    
        if(!ctx.state)
        {
            ctx.state = this.config.state
        }

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id)
        return await view.render('pages/master/data-source-items/detail', {...ctx.state, pageAttr: this.config.view, baseUrl: this.config.baseUrl, data: response.data})

    }
}
