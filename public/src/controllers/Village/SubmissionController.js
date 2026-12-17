import view from "../../core/view.js";
import { CrudController } from "../CrudController.js";

export default class SubmissionController extends CrudController {

    config = {
        baseUrl: '/village/submissions',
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
            endpoint: '/village/submissions',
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
            title: 'Daftar Pengajuan',
            subtitle: 'Daftar Pengajuan',
            createLabel: 'Buat Pengajuan',
            breadcrumbs: [],
            columns: [
                {label: 'No. Surat', key: 'letter_number'},
                {label: 'Tanggal Surat', key: 'letter_date'},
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
                    url: row => { return '/village/submissions/' + row.id }, 
                    class: '',
                    permissions: ['instances.village'],
                },
                {
                    label: 'Kirim Usulan', type: 'button', 
                    class: 'btn-kirim-usulan',
                    condition: row => row.status == 'draft' && row.attachment_url,
                    permissions: ['instances.village'],
                },
            ],
            headerActions: [
                {
                    label: '<i class="bi bi-plus-lg me-2"></i> Buat Pengajuan', route: '/village/submissions/create', type: 'link',
                    class: 'btn btn-success rounded-0',
                    permissions: ['instances.village'],
                }
            ],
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

            ctx.on('.btn-kirim-usulan', 'click', async e => {
                const el = e.currentTarget
                const id = el.dataset.rowid

                Swal.fire({
                    title: "Apakah anda yakin akan mengirim usulan ini?",
                    text: "Tindakan ini tidak bisa dikembalikan! Pastikan data yang diusulkan sudah benar",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                }).then(async (result) => {
                /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed)
                    {
                        await ctx.http.patch('/village/submissions/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
                        this.loadData(ctx)
                    }
                });
            })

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
        })

        return await view.render('crud/index', {
            ...ctx.state, 
            baseUrl: this.config.baseUrl, 
            list: this.config.list
        })

    }

    async create(ctx){
    
        if(!ctx.state)
        {
            ctx.state = this.config.state
        }

        ctx.onMounted(() => {

            ctx.on('#crud-form', 'submit', async e => {
                e.preventDefault()

                const formData = new FormData(e.currentTarget)

                await ctx.http.post(ctx.state.endpoint, formData)

                ctx.flash("success", "Data created.");

                ctx.redirect(this.config.baseUrl)

                return false;
            })
        })

        const candidateRequest = await ctx.http.get('/village/candidates/submission?instrument_code=AST-ADM-01-A')
        const candidates = candidateRequest.data

        return await view.render('pages/village/submission-form', {
            ...ctx.state, 
            pageAttr: {
                title: 'Buat Pengajuan',
                subtitle: 'Isi form untuk membuat pengajuan',
                breadcrumbs: [
                    {label: 'Pengajuan', route: '/village/submissions'}
                ],
                fields: [
                    {name: 'letter_number', label: 'No. Surat', type: 'text', required: true},
                    {name: 'letter_date', label: 'Tanggal Surat', type: 'date', required: true},
                ],
            }, 
            baseUrl: this.config.baseUrl, 
            data: {},
            candidates, instrument_code: 'AST-ADM-01-B'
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

            ctx.on('.btn-kirim-usulan', 'click', async e => {
                const el = e.currentTarget
                const id = el.dataset.rowid

                Swal.fire({
                    title: "Apakah anda yakin akan mengirim usulan ini?",
                    text: "Tindakan ini tidak bisa dikembalikan! Pastikan data yang diusulkan sudah benar",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                }).then(async (result) => {
                /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed)
                    {
                        await ctx.http.patch('/village/submissions/' + id + '/publish')
                        Swal.fire("Data berhasil dipublish!", "", "success");
                        ctx.redirect('/village/submissions/' + ctx.params.id)
                    }
                });
            })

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

                        await ctx.http.post('/village/submissions/' + instrumentId + '/upload', formData)

                        ctx.flash("success", "Data Berhasil Disimpan.");

                        ctx.redirect(this.config.baseUrl + '/' + ctx.params.id)
                    }
                });

                return false
            })
        })

        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id)
        const data = response.data
        const actions = [{
            label: '<i class="bi bi-send"></i> Kirim Usulan', type: 'button', 
            class: 'btn-kirim-usulan btn btn-success rounded-0',
            condition: row => row.status == 'draft' && row.attachment_url,
            permissions: ['instances.village'],
        }]
        return await view.render('pages/village/submission-detail', {...ctx.state, pageAttr: {
            breadcrumbs: [
                {label: 'Pengajuan', route: '/village/submissions'}
            ],
            title: 'Detail Pengajuan',
            subtitle: 'Detail data pengajuan',
            fields: [
                {key: 'letter_number', label: 'No. Surat', type: 'text', required: true},
                {key: 'letter_date', label: 'Tanggal Surat', type: 'date', required: true},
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