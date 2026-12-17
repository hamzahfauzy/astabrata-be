import view from "../../core/view.js";
import { CrudController } from "../CrudController.js";

export default class VillageSubmissionController extends CrudController {
    
    config = {
        baseUrl: '/region/village-submissions',
        state: {
            data: [],
            selectedRoles: [],
            meta: {
                from: 0,
                last_page: 0,
                page: 0,
                per_page: 0,
                to: 0,
                total: 0
            },
            endpoint: '/region/village-submissions',
            query: {
                per_page: 20,
                page: 1,
                search: ''
            },
            loaded: false,
            isLoading: true
        },
        searchFields: [],
        list: {
            title: 'Daftar Usulan Desa/Kelurahan',
            subtitle: 'Daftar Usulan Desa/Kelurahan',
            createLabel: '',
            breadcrumbs: [],
            columns: [
                {label: 'No. Surat', key: 'letter_number'},
                {label: 'Tanggal Surat', key: 'letter_date'},
                {label: 'Desa/Kelurahan', key: 'i_creator_name'},
                {
                    label: 'Status', key: 'status',
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data == 'diusulkan' ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-dark bg-default-subtle border-default-subtle')+'">value</span>'
                        return template.replace('value', data.toUpperCase())
                    }
                },
                {
                    label: 'Kelengkapan', key: 'attachment_url', 
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-danger-emphasis bg-danger-subtle border-danger-subtle')+'">value</span>'
                        return template.replace('value', data ? 'Lengkap' : 'Belum Lengkap')
                    }
                },
                {label: 'Dibuat Pada', key: 'created_at'},
            ],
            filters: [],
            actions: [
                {
                    label: 'Lihat', type: 'link', 
                    url: row => { return '/region/village-submissions/' + row.id }, 
                    class: '',
                    permissions: ['instances.region'],
                },
            ],
            headerActions: [],
        }
    }

    async show(ctx){
            
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.success = ctx.flash("success");
        }

        ctx.onMounted(() => {

            if(!ctx.state.loaded) {
                ctx.state.loaded = true;
            }

        })

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id)
        const data = response.data
        const actions = []
        return await view.render('pages/village/submission-detail', {...ctx.state, pageAttr: {
            breadcrumbs: [
                {label: 'Pengajuan', route: '/region/village-submissions'}
            ],
            title: 'Detail Pengajuan',
            subtitle: 'Detail data pengajuan',
            fields: [
                {key: 'letter_number', label: 'No. Surat', type: 'text', required: true},
                {key: 'letter_date', label: 'Tanggal Surat', type: 'date', required: true},
                {key: 'i_creator_name', label: 'Desa/Kelurahan', type: 'text', required: true},
                {
                    label: 'Status', key: 'status',
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data == 'diusulkan' ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-dark bg-default-subtle border-default-subtle')+'">value</span>'
                        return template.replace('value', data.toUpperCase())
                    }
                },
                {
                    label: 'Kelengkapan', key: 'attachment_url', 
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-danger-emphasis bg-danger-subtle border-danger-subtle')+'">value</span>'
                        return template.replace('value', data ? 'Lengkap' : 'Belum Lengkap')
                    }
                },
            ],
        }, baseUrl: this.config.baseUrl, data, actions})
    }

}