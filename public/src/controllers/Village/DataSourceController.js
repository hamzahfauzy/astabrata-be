import view from "../../core/view.js";
import { CrudController } from "../CrudController.js";

export default class DataSourceController extends CrudController {

    config = {
        baseUrl: '/village/data-sources',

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
            endpoint: '/village/data-sources',
            query: {
                per_page: 20,
                page: 1,
                search: ''
            },
            loaded: false,
            isLoading: true
        },

        list: {
            title: 'Data Calon Sasaran',
            subtitle: 'Data Calon Sasaran',
            createLabel: '',
            breadcrumbs: [],

            columns: [
                {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/village/data-sources/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                {label: 'Nama', key: 'name', value: (data, row) => '<a href="/village/data-sources/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                {
                    label: 'Status Identifikasi', key: 'is_identificated', 
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-danger-emphasis bg-danger-subtle border-danger-subtle')+'">value</span>'
                        return template.replace('value', data ? 'Sudah Identifikasi Awal' : 'Belum')
                    }
                },
            ],

            filters: [],

            actions: [
                {
                    label: 'Detail',
                    type: 'link',
                    url: row => '/village/data-sources/' + row.id,
                    class: '',
                    permissions: ['instances.village']
                },
                {
                    label: 'Form Identifikasi',
                    type: 'link',
                    condition: row => !row.is_identificated,
                    url: row => '/village/candidates/' + row.id + '/identification',
                    class: '',
                    permissions: ['instances.village']
                },
            ],

            headerActions: []
        },

        view: {
            breadcrumbs: [
                {
                    label: 'Data Calon Sasaran',
                    route: '/village/data-sources'
                }
            ],

            title: 'Detail Calon Sasaran',
            subtitle: 'Detail Data Calon Sasaran berdasarkan sumber data',

            fields: [
                { label: 'NIK', key: 'nik' },
                { label: 'No. KK', key: 'no_kk' },
                { label: 'Nama', key: 'name' },
                { label: 'Kecamatan', key: 'region_name' },
                { label: 'Desa / Kelurahan', key: 'village_name' },
                { label: 'Alamat', key: 'address' },
            ]
        },
    };

    async show(ctx){
    
        if(!ctx.state)
        {
            ctx.state = this.config.state
        }

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id)
        const actions = [{
            label: '<i class="bi bi-arrow-right-circle me-2"></i> Form Identifikasi',
            type: 'link',
            condition: d => !d.is_identificated,
            url: row => '/village/candidates/' + ctx.params.id + '/identification',
            class: 'btn btn-primary rounded-0',
            permissions: ['instances.village']
        }]
        return await view.render('pages/village/detail', {...ctx.state, pageAttr: this.config.view, baseUrl: this.config.baseUrl, data: response.data, actions})

    }

}
