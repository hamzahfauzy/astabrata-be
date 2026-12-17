import view from "../../core/view.js";
import { CrudController } from "../CrudController.js";

export default class AdministrationController extends CrudController {
    
    config = {
        baseUrl: '/region/administrations',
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
            endpoint: '/region/candidates',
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
            title: 'Data Administrasi',
            subtitle: 'Data Administrasi',
            createLabel: '',
            breadcrumbs: [],
            columns: [
                {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/region/administrations/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                {label: 'Nama', key: 'name', value: (data, row) => '<a href="/region/administrations/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                {label: 'Desa / Kelurahan', key: 'village_name'},
                {
                    label: 'Status', key: 'instrument_status',
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data == 'diusulkan' ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-dark bg-default-subtle border-default-subtle')+'">value</span>'
                        return template.replace('value', data.toUpperCase())
                    }
                },
                {
                    label: 'Lampiran', key: 'attachment_url',
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-danger-emphasis bg-danger-subtle border-danger-subtle')+'">value</span>'
                        return template.replace('value', data ? 'Sudah Diupload' : 'Belum Diupload')
                    }
                },
            ],
            filters: [],
            actions: [
                {
                    label: 'Lihat', type: 'link', 
                    url: row => { return '/region/administrations/' + row.id }, 
                    class: '',
                    permissions: ['instances.region'],
                },
                {
                    label: 'Publish', type: 'button',
                    condition: row => row.instrument_status == 'draft' && row.is_filled,
                    class: 'btn-publish',
                    idKey: 'instrument_id',
                    permissions: ['instances.region']
                },
                {
                    label: 'Verifikasi', type: 'link',
                    condition: row => !row.is_filled,
                    url: row => '/region/administrations/' + row.data_source_item_id + '/verification',
                    class: '',
                    permissions: ['instances.region']
                }
            ],
            headerActions: [],
        }
    }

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

            ctx.on('.datatable-navigation', 'click', async e => {
                e.preventDefault();

                const link = e.target;
                const path = link.getAttribute("href");

                const currentUrl = new URL(location.href);
                const targetUrl = new URL(path, location.origin);

                // Gabungkan parameter current URL ke target URL
                const params = new URLSearchParams(currentUrl.search);

                targetUrl.searchParams.forEach((value, key) => {
                    params.set(key, value);
                });

                // Update URL
                targetUrl.search = params.toString();

                history.pushState({}, "", targetUrl.pathname + targetUrl.search);

                // Update query context
                ctx.query = Object.fromEntries(
                    new URLSearchParams(targetUrl.search)
                );

                document.querySelector('.data-loading').classList.remove('d-none')

                // console.log(ctx.query)
                await this.loadData(ctx);

                // document.querySelector('.data-loading').classList.add('d-none')

                return false
            })

            ctx.on('#searchForm', 'submit', async e => {
                e.preventDefault()

                const search = document.querySelector('input[name=search]').value
                const path = this.config.baseUrl + '/?page=1&search=' + search

                const currentUrl = new URL(location.href);
                const targetUrl = new URL(path, location.origin);

                // Gabungkan parameter current URL ke target URL
                const params = new URLSearchParams(currentUrl.search);

                targetUrl.searchParams.forEach((value, key) => {
                    params.set(key, value);
                });

                // Update URL
                targetUrl.search = params.toString();

                history.pushState({}, "", targetUrl.pathname + targetUrl.search);

                // Update query context
                ctx.query = Object.fromEntries(
                    new URLSearchParams(targetUrl.search)
                );

                document.querySelector('.data-loading').classList.remove('d-none')

                // console.log(ctx.query)
                await this.loadData(ctx);

                // document.querySelector('.data-loading').classList.add('d-none')

                return false
            })

            ctx.on('.btn-publish', 'click', e => {
                const el = e.currentTarget
                const id = el.dataset.rowid
                
                Swal.fire({
                    title: "Apakah anda yakin mempublish data ini?",
                    text: "Tindakan ini tidak bisa dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                }).then(async (result) => {
                /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed)
                    {
                        await ctx.http.patch('/region/candidates/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
                        await this.loadData(ctx)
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

            ctx.on('.attachment', 'change', async e => {
                e.preventDefault()

                Swal.fire({
                    title: "Apakah anda yakin akan mengunggah berkas ini?",
                    text: "Pastikan data yang diunggah sudah benar!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                }).then(async (result) => {
                /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed)
                    {
                        const formData = new FormData()
                        formData.append('attachment', e.target.files[0])
                        const instrumentId = e.target.dataset.instrumentid

                        await ctx.http.post(ctx.state.endpoint + '/' + instrumentId + '/upload', formData)

                        ctx.flash("success", "Data Berhasil Disimpan.");

                        ctx.redirect( '/region/administrations/' + ctx.params.id)
                    }
                    else
                    {
                        e.target.value = ''
                    }
                });

                
                return false
            })

            ctx.on('.btn-publish', 'click', e => {
                const el = e.currentTarget
                const id = el.dataset.rowid
                
                Swal.fire({
                    title: "Apakah anda yakin mempublish data ini?",
                    text: "Tindakan ini tidak bisa dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                }).then(async (result) => {
                /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed)
                    {
                        await ctx.http.patch('/region/candidates/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
                        ctx.redirect('/region/administrations/' + ctx.params.id)
                    }
                });
            })

        })

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id)
        const data = response.data
        data.instrument = data.instruments.find(i => i.code == 'AST-ADM-01-F')
        data.instrument_id = data.instrument.id
        const actions = [
            {
                label: '<i class="bi bi-check-square"></i> Publish', type: 'button',
                condition: row => row.instrument.status == 'draft' && row.instrument.attachment_url,
                class: 'btn-publish btn btn-success rounded-0',
                idKey: 'instrument_id',
                permissions: ['instances.region']
            },
            {
                label: '<i class="bi bi-arrow-right-circle me-2"></i> Verifikasi',
                type: 'link',
                condition: row => !Object.entries(row.instrument.form_data).length,
                url: row => '/region/administrations/' + row.data_source_item_id + '/verification',
                class: 'btn btn-success rounded-0',
                permissions: ['instances.region']
            }
        ]
        return await view.render('instruments/detail', {...ctx.state, pageAttr: {
            breadcrumbs: [
                {label: 'Administrasi', route: '/region/administrations'}
            ],
            title: 'Detail Administrasi',
            subtitle: 'Detail data administrasi',
            fields: [
                { label: 'NIK', key: 'nik' },
                { label: 'No. KK', key: 'no_kk' },
                { label: 'Nama', key: 'name' },
                { label: 'Kecamatan', key: 'region_name' },
                { label: 'Desa / Kelurahan', key: 'village_name' },
                { label: 'Alamat', key: 'address' },
            ],
        }, baseUrl: this.config.baseUrl, data, actions, fill_url: this.config.baseUrl+'/'+ctx.params.id+'/fill'})
    }

    async form(ctx){
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.success = ctx.flash("success");
        }

        ctx.onMounted(() => {

            ctx.on('#crud-form', 'submit', async e => {
                e.preventDefault()

                const formData = new FormData(e.currentTarget)

                await ctx.http.post(ctx.state.endpoint + '/' + ctx.params.id + '/verification', formData)

                ctx.flash("success", "Data Berhasil Disimpan.");

                ctx.redirect(this.config.baseUrl)

                return false;
            })
        })

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id + '/verification')
        const form = response.data.form
        const data = response.data.source

        return await view.render('instruments/form', {...ctx.state, pageAttr: {
            breadcrumbs: [
                {
                    label: 'Cek Administrasi',
                    route: '/region/candidatees'
                }
            ],

            title: 'Form Verifikasi',
            subtitle: 'Form Verifikasi',

            fields: [
                { label: 'NIK', key: 'nik' },
                { label: 'No. KK', key: 'no_kk' },
                { label: 'Nama', key: 'name' },
                { label: 'Kecamatan', key: 'region_name' },
                { label: 'Desa / Kelurahan', key: 'village_name' },
                { label: 'Alamat', key: 'address' },
            ]
        }, baseUrl: this.config.baseUrl, data, form})
    }

    async monitoring(ctx){
        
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

            ctx.on('.datatable-navigation', 'click', async e => {
                e.preventDefault()

                // console.log(e)
                const link = e.target;
                const path = link.getAttribute("href")
                history.pushState({}, "", path);
                ctx.query = Object.fromEntries(
                    new URLSearchParams(location.search)
                )
                document.querySelector('.data-loading').classList.remove('d-none')

                // console.log(ctx.query)
                await this.loadData(ctx);

                // document.querySelector('.data-loading').classList.add('d-none')

                return false
            })

            ctx.on('#searchForm', 'submit', async e => {
                e.preventDefault()

                const search = document.querySelector('input[name=search]').value
                const path = '/region/monitoring?search=' + search

                history.pushState({}, "", path);
                ctx.query = Object.fromEntries(
                    new URLSearchParams(location.search)
                )
                document.querySelector('.data-loading').classList.remove('d-none')

                // console.log(ctx.query)
                await this.loadData(ctx);

                // document.querySelector('.data-loading').classList.add('d-none')

                return false
            })
        })

        return await view.render('crud/index', {
            ...ctx.state, 
            baseUrl: '/region/monitoring', 
            list: {
                title: 'Monitoring',
                subtitle: 'Data Monitoring Usulan',
                createLabel: '',
                breadcrumbs: [],

                columns: [
                    {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/region/administrations/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                    {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                    {label: 'Nama', key: 'name', value: (data, row) => '<a href="/region/administrations/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                    {label: 'Desa / Kelurahan', key: 'village_name'},
                    {label: 'Tahapan Terakhir', key: 'last_instrument_code'},
                ],

                filters: [],

                actions: [
                    {
                        label: 'Detail',
                        type: 'link',
                        url: row => '/region/administrations/' + row.id,
                        class: '',
                        permissions: ['instances.region']
                    },
                ],

                headerActions: []
            },
        })

    }

}