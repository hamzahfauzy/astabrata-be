import { CrudController } from "../CrudController.js";

export default class RegionController extends CrudController {

    config = {
        baseUrl: '/master/regions',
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
            endpoint: '/master/regions/get',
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
            title: 'Kecamatan',
            subtitle: 'Daftar Kecamatan',
            createLabel: 'Input Data Kecamatan',
            breadcrumbs: [],
            columns: [
                {label: 'Kode Kecamatan', key: 'code', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                {label: 'Nama', key: 'name'},
            ],
            filters: [],
            actions: [],
            headerActions: [],
        },
    }

}