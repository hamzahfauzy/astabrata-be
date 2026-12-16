import { CrudController } from "./CrudController.js";
import view from "../core/view.js";

export default class LogController extends CrudController {

    config = {
        baseUrl: '/logs',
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
            endpoint: '/logs',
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
            title: 'Log Aktivitas',
            subtitle: 'Daftar Log Aktivitas',
            createLabel: '',
            breadcrumbs: [],
            columns: [
                {label: 'Created At', key: 'created_at'},
                {label: 'IP Address', key: 'ip_address'},
                {label: 'Request ID', key: 'request_id'},
                {label: 'Log Type', key: 'log_type'},
                {label: 'Method', key: 'method'},
                {label: 'URL', key: 'url'},
                // {label: 'Status Code', key: 'status_code'},
                // {label: 'Payload', key: 'payload'},
                // {label: 'Duration', key: 'duration'},
                
            ],
            filters: [],
            actions: [
                {
                    label: 'Lihat', type: 'link', 
                    url: row => { return '/logs/' + row.id }, 
                    class: '',
                    permissions: ['logs.show'],
                },
            ],
            headerActions: [],
        },
        view: {
            breadcrumbs: [
                {label: 'Log Aktivitas', route: '/logs'}
            ],
            title: 'Detail Aktivitas',
            subtitle: 'Detail data aktivitas',
            fields: [
                {label: 'Created At', key: 'created_at'},
                {label: 'IP Address', key: 'ip_address'},
                {label: 'Request ID', key: 'request_id'},
                {label: 'Log Type', key: 'log_type'},
                {label: 'Method', key: 'method'},
                {label: 'URL', key: 'url'},
                {label: 'Status Code', key: 'status_code'},
                {label: 'Payload', key: 'payload', value: data => '<pre><code>'+JSON.stringify(JSON.parse(data), undefined, 2)+'</code></pre>'},
            ],
        },
    }

}