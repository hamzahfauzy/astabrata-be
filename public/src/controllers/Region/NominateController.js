import view from "../../core/view.js";
import { CrudController } from "../CrudController.js";

export default class NominateController extends CrudController {
    
    config = {
        baseUrl: '/region/nominates',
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
            endpoint: '/region/nominates',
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
            title: 'Data Nominatif',
            subtitle: 'Data Nominatif',
            createLabel: '',
            breadcrumbs: [],
            columns: [
                {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/region/administrations/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                {label: 'Nama', key: 'name', value: (data, row) => '<a href="/region/administrations/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                {label: 'Desa / Kelurahan', key: 'village_name'},
            ],
            filters: [],
            actions: [
                {
                    label: 'Lihat', type: 'link', 
                    url: row => { return '/region/administrations/' + row.id }, 
                    class: '',
                    permissions: ['instances.region'],
                },
            ],
            headerActions: [],
        }
    }

}