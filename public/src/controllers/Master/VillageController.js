import { CrudController } from "../CrudController.js";

export default class VillageController extends CrudController {

    config = {
        baseUrl: '/master/villages',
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
            endpoint: '/master/villages',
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
            title: 'Desa / Kelurahan',
            subtitle: 'Daftar Desa / Kelurahan',
            createLabel: 'Input Data Desa / Kelurahan',
            breadcrumbs: [],
            columns: [
                {label: 'Kode Desa/Kelurahan', key: 'code', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                {label: 'Kecamatan', key: 'region_name'},
                {label: 'Nama', key: 'name'},
            ],
            filters: [],
            actions: [],
            headerActions: [],
        },
    }

}