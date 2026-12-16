import view from "../../core/view.js";
import { CrudController } from "../CrudController.js";

export default class CandidateController extends CrudController {

    config = {
        baseUrl: '/village/candidates',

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
            endpoint: '/village/candidates',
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
            title: 'Identifikasi Awal',
            subtitle: 'Data identifikasi awal',
            createLabel: '',
            breadcrumbs: [],

            columns: [
                {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/village/candidates/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                {label: 'Nama', key: 'name', value: (data, row) => '<a href="/village/candidates/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                {
                        label: 'Status', key: 'instrument_status',
                        value: function(data, record){
                            const template = '<span class="badge rounded-pill px-3 py-2 border '+(data == 'diusulkan' ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-dark bg-default-subtle border-default-subtle')+'">value</span>'
                            return template.replace('value', data.toUpperCase())
                        }
                    },
                {
                    label: 'Hasil Identifikasi', key: 'eligible_next_stage',
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-danger-emphasis bg-danger-subtle border-danger-subtle')+'">value</span>'
                        return template.replace('value', data ? 'Lanjutkan Usulan' : 'Tidak dapat dilanjutkan')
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
                    label: 'Detail',
                    type: 'link',
                    url: row => '/village/candidates/' + row.id,
                    class: '',
                    permissions: ['instances.village']
                },
                {
                    label: 'Publish', type: 'button',
                    condition: row => row.instrument_status == 'draft' && row.attachment_url,
                    idKey: 'instrument_id',
                    class: 'btn-publish',
                    permissions: ['instances.village']
                },
            ],

            headerActions: []
        },

        view: {
            breadcrumbs: [
                {
                    label: 'Identifikasi Awal',
                    route: '/village/candidates'
                }
            ],

            title: 'Detail Identifikasi Awal',
            subtitle: 'Detail Identifikasi Awal Sasaran berdasarkan sumber data',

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
                        await ctx.http.patch(ctx.state.endpoint + '/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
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

                        ctx.redirect(this.config.baseUrl + '/' + ctx.params.id)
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
                        await ctx.http.patch(ctx.state.endpoint + '/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
                        ctx.redirect(this.config.baseUrl + '/' + ctx.params.id)
                    }
                });
            })
        })

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id)
        const data = response.data
        data.instruments = data.instruments.filter(instrument => instrument.code == 'AST-IDI-01')
        data.instrument_id = data.instruments[0].id
        const actions = [
            {
                label: '<i class="bi bi-check-square"></i> Publish', type: 'button',
                condition: row => row.instruments[0].status == 'draft' && row.instruments[0].attachment_url,
                class: 'btn-publish btn btn-success rounded-0',
                idKey: 'instrument_id',
                permissions: ['instances.village']
            }
        ]
        return await view.render('instruments/detail', {...ctx.state, pageAttr: this.config.view, baseUrl: this.config.baseUrl, data, actions})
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
                const path = '/village/monitoring?search=' + search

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
            baseUrl: '/village/monitoring', 
            list: {
                title: 'Monitoring',
                subtitle: 'Data Monitoring Usulan',
                createLabel: '',
                breadcrumbs: [],

                columns: [
                    {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/village/monitoring/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                    {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                    {label: 'Nama', key: 'name', value: (data, row) => '<a href="/village/monitoring/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                    {label: 'Tahapan Terakhir', key: 'last_instrument_code'},
                ],

                filters: [],

                actions: [
                    {
                        label: 'Detail',
                        type: 'link',
                        url: row => '/village/monitoring/' + row.id,
                        class: '',
                        permissions: ['instances.village']
                    },
                ],

                headerActions: []
            },
        })

    }

    async monitoringDetail(ctx){
    
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.success = ctx.flash("success");
        }

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id)
        const data = response.data
        data.instruments = data.instruments.filter(i => i.status == 'publish')
        const actions = []
        return await view.render('instruments/detail', {...ctx.state, pageAttr: {
            breadcrumbs: [
                {
                    label: 'Monitoring',
                    route: '/village/monitoring'
                }
            ],

            title: 'Detail Monitoring',
            subtitle: 'Detail Monitoring Sasaran berdasarkan sumber data',

            fields: [
                { label: 'NIK', key: 'nik' },
                { label: 'No. KK', key: 'no_kk' },
                { label: 'Nama', key: 'name' },
                { label: 'Kecamatan', key: 'region_name' },
                { label: 'Desa / Kelurahan', key: 'village_name' },
            ]
        }, baseUrl: '/village/monitoring', data, actions})
    }

    async identification(ctx){
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.success = ctx.flash("success");
        }

        ctx.onMounted(() => {

            ctx.on('#crud-form', 'submit', async e => {
                e.preventDefault()

                const formData = new FormData(e.currentTarget)

                await ctx.http.post(ctx.state.endpoint + '/' + ctx.params.id + '/identification', formData)

                ctx.flash("success", "Data Berhasil Disimpan.");

                ctx.redirect(this.config.baseUrl)

                return false;
            })
        })

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id + '/identification')
        const form = response.data.form
        return await view.render('instruments/form', {...ctx.state, pageAttr: {
            breadcrumbs: [
                {
                    label: 'Identifikasi Awal',
                    route: '/village/candidatees'
                }
            ],

            title: 'Form Identifikasi Awal',
            subtitle: 'Form Identifikasi Awal',

            fields: []
        }, baseUrl: this.config.baseUrl, data: response.data.source, form})
    }

    async availability(ctx){
    
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.endpoint = '/village/availabilities'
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
                const path = '/village/availabilities?page=1&search=' + search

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
                        await ctx.http.patch('/village/availabilities/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
                        this.loadData(ctx)
                    }
                });
            })
        })

        return await view.render('crud/index', {
            ...ctx.state, 
            baseUrl: '/village/availabilities', 
            list: {
                title: 'Administrasi Kesediaan',
                subtitle: 'Data Administrasi Kesediaan',
                createLabel: '',
                breadcrumbs: [],

                columns: [
                    {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/village/availabilities/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                    {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                    {label: 'Nama', key: 'name', value: (data, row) => '<a href="/village/availabilities/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                    {
                        label: 'Status', key: 'instrument_status',
                        value: function(data, record){
                            if(!data) return ''
                            const template = '<span class="badge rounded-pill px-3 py-2 border '+(data == 'diusulkan' ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-dark bg-default-subtle border-default-subtle')+'">value</span>'
                            return template.replace('value', data.toUpperCase())
                        }
                    },
                    {
                        label: 'Hasil Identifikasi', key: 'eligible_next_stage',
                        value: function(data, record){
                            const template = '<span class="badge rounded-pill px-3 py-2 border '+(data ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-danger-emphasis bg-danger-subtle border-danger-subtle')+'">value</span>'
                            return template.replace('value', data ? 'Lanjutkan Usulan' : 'Tidak dapat dilanjutkan')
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
                        label: 'Detail',
                        type: 'link',
                        url: row => '/village/availabilities/' + row.id,
                        class: '',
                        permissions: ['instances.village']
                    },
                    {
                        label: 'Publish', type: 'button',
                        condition: row => row.instrument_status == 'draft' && row.attachment_url,
                        class: 'btn-publish',
                        permissions: ['instances.village']
                    },
                ],

                headerActions: []
            },
        })

    }

    async availabilityDetail(ctx){
    
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.success = ctx.flash("success");
            ctx.state.endpoint = '/village/availabilities'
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

                        ctx.redirect( '/village/availabilities/' + ctx.params.id)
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
                        await ctx.http.patch('/village/availabilities/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
                        ctx.redirect('/village/availabilities/' + ctx.params.id)
                    }
                });
            })
        })

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id)
        const data = response.data
        data.instruments = data.instruments.filter(instrument => ['AST-KSD-01'].includes(instrument.code))
        data.instrument_id = data.instruments[0].id
        const actions = [
            {
                label: '<i class="bi bi-check-square"></i> Publish', type: 'button',
                condition: row => row.instruments[0].status == 'draft' && row.instruments[0].attachment_url,
                class: 'btn-publish btn btn-success rounded-0',
                idKey: 'instrument_id',
                permissions: ['instances.village']
            }
        ]
        return await view.render('instruments/detail', {...ctx.state, pageAttr: {
            breadcrumbs: [
                {
                    label: 'Administrasi Kesediaan',
                    route: '/village/availabilities'
                }
            ],

            title: 'Detail Administrasi Kesediaan',
            subtitle: 'Detail Administrasi Kesediaan Sasaran berdasarkan sumber data',

            fields: this.config.view.fields,
        }, baseUrl: '/village/availabilities', data, actions})
    }

    async statement(ctx){
    
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.endpoint = '/village/statements'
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
                const path = '/village/statements?search=' + search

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
                        await ctx.http.patch('/village/statements/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
                        this.loadData(ctx)
                    }
                });
            })
        })

        return await view.render('crud/index', {
            ...ctx.state, 
            baseUrl: '/village/statements', 
            list: {
                title: 'Administrasi Keterangan',
                subtitle: 'Data Administrasi Keterangan',
                createLabel: '',
                breadcrumbs: [],

                columns: [
                    {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/village/statements/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                    {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                    {label: 'Nama', key: 'name', value: (data, row) => '<a href="/village/statements/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                    {
                        label: 'Status', key: 'instrument_status',
                        value: function(data, record){
                            const template = '<span class="badge rounded-pill px-3 py-2 border '+(data == 'diusulkan' ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-dark bg-default-subtle border-default-subtle')+'">value</span>'
                            return template.replace('value', data.toUpperCase())
                        }
                    },
                    {
                        label: 'Hasil Identifikasi', key: 'eligible_next_stage',
                        value: function(data, record){
                            const template = '<span class="badge rounded-pill px-3 py-2 border '+(data ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-danger-emphasis bg-danger-subtle border-danger-subtle')+'">value</span>'
                            return template.replace('value', data ? 'Lanjutkan Usulan' : 'Tidak dapat dilanjutkan')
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
                        label: 'Detail',
                        type: 'link',
                        url: row => '/village/statements/' + row.id,
                        class: '',
                        permissions: ['instances.village']
                    },
                    {
                        label: 'Publish', type: 'button',
                        condition: row => row.instrument_status == 'draft' && row.attachment_url,
                        class: 'btn-publish',
                        idKey: 'instrument_id',
                        permissions: ['instances.village']
                    }
                ],

                headerActions: []
            },
        })

    }

    async statementDetail(ctx){
    
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.success = ctx.flash("success");
            ctx.state.endpoint = '/village/statements'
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

                        ctx.redirect( '/village/statements/' + ctx.params.id)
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
                        await ctx.http.patch('/village/statements/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
                        ctx.redirect( '/village/statements/' + ctx.params.id)
                    }
                });
            })
        })

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id)
        const data = response.data
        data.instruments = data.instruments.filter(instrument => ['AST-ADM-01-A'].includes(instrument.code))
        data.instrument_id = data.instruments[0].id
        const actions = [
            {
                label: '<i class="bi bi-check-square"></i> Publish', type: 'button',
                condition: row => row.instruments[0].status == 'draft' && row.instruments[0].attachment_url,
                class: 'btn-publish btn btn-success rounded-0',
                idKey: 'instrument_id',
                permissions: ['instances.village']
            }
        ]
        return await view.render('instruments/detail', {...ctx.state, pageAttr: {
            breadcrumbs: [
                {
                    label: 'Administrasi Kesediaan',
                    route: '/village/statements'
                }
            ],

            title: 'Detail Administrasi Kesediaan',
            subtitle: 'Detail Administrasi Kesediaan Sasaran berdasarkan sumber data',

            fields: this.config.view.fields
        }, baseUrl: '/village/statements', data, actions})
    }
    
}
