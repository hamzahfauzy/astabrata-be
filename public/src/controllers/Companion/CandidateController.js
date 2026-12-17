import view from "../../core/view.js";
import { CrudController } from "../CrudController.js";

export default class CandidateController extends CrudController {

    config = {
        baseUrl: '/companion/candidates',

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
            endpoint: '/companion/candidates',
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
            title: 'Daftar Verifikasi',
            subtitle: 'Data Daftar Verifikasi',
            createLabel: '',
            breadcrumbs: [],

            columns: [
                {label: 'NIK', key: 'nik', value: (data, row) => '<a href="/companion/candidates/'+row.id+'" router-link class="text-decoration-none fw-bold"><span class="text-decoration-none link-brand font-monospace small">' + data + '</span></a>'},
                {label: 'No. KK', key: 'no_kk', value: data => '<span class="text-decoration-none link-brand font-monospace small">' + data + '</span>'},
                {label: 'Nama', key: 'name', value: (data, row) => '<a href="/companion/candidates/'+row.id+'" router-link class="text-decoration-none link-brand fw-bold">' + data + '</a>'},
                {
                    label: 'Status', key: 'instrument_status',
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data == 'diusulkan' ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-dark bg-default-subtle border-default-subtle')+'">value</span>'
                        return template.replace('value', data.toUpperCase())
                    }
                },
                  {
                    label: 'Instrumen', key: 'is_filled',
                    value: function(data, record){
                        const template = '<span class="badge rounded-pill px-3 py-2 border '+(data ? 'text-success-emphasis bg-success-subtle border-success-subtle' : 'text-danger-emphasis bg-danger-subtle border-danger-subtle')+'">value</span>'
                        return template.replace('value', data ? 'Sudah Input' : 'Belum Input')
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
                    url: row => '/companion/candidates/' + row.id,
                    class: '',
                    permissions: ['instances.companion']
                },
                {
                    label: 'Isi Instrumen',
                    type: 'link',
                    condition: row => !row.is_filled,
                    url: row => '/companion/candidates/' + row.data_source_item_id + '/instrument-form',
                    class: '',
                    permissions: ['instances.companion']
                },
                {
                    label: 'Publish', type: 'button',
                    condition: row => row.instrument_status == 'draft' && row.attachment_url,
                    idKey: 'instrument_id',
                    class: 'btn-publish',
                    permissions: ['instances.companion']
                },
            ],

            headerActions: []
        },
        view: {
            breadcrumbs: [
                {
                    label: 'Daftar Verifikasi',
                    route: '/companion/candidates'
                }
            ],

            title: 'Detail Daftar Verifikasi',
            subtitle: 'Detail Daftar Verifikasi Sasaran berdasarkan sumber data',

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
        data.instruments = data.instruments.filter(instrument => instrument.code == 'AST-PPSE-01')
        data.instrument_id = data.instruments[0].id
        const actions = [
            {
                label: '<i class="bi bi-check-square"></i> Publish', type: 'button',
                condition: row => row.instruments[0].status == 'draft' && row.instruments[0].attachment_url,
                class: 'btn-publish btn btn-success rounded-0',
                idKey: 'instrument_id',
                permissions: ['instances.companion']
            },
            {
                label: '<i class="bi bi-arrow-right-circle me-2"></i> Isi Instrumen',
                type: 'link',
                condition: row => !Object.entries(row.instruments[0].form_data).length,
                url: row => '/companion/candidates/' + row.data_source_item_id + '/instrument-form',
                class: 'btn btn-success rounded-0',
                permissions: ['instances.companion']
            },
        ]
        return await view.render('instruments/detail', {...ctx.state, pageAttr: this.config.view, baseUrl: this.config.baseUrl, data, actions})
    }

    async form(ctx){
        if(!ctx.state)
        {
            ctx.state = this.config.state
            ctx.state.success = ctx.flash("success");
        }

        ctx.onMounted(() => {
            ctx.loadScript('/assets/js/rab.js')
            ctx.loadScript('/assets/js/penghasilan.js')

            document.querySelector('[name="periods[region]"]')?.addEventListener('change', async e => {
                const region = e.target.value
                const villages = await ctx.http.get('/villages/find-by-region-name/' + region)
                const selectMenu = document.querySelector('select[name="periods[village]"]');

                // Clear the dropdown
                selectMenu.innerHTML = '';

                // Loop through the data and append each option
                villages.data.forEach(item => {
                    selectMenu.add(new Option(item.name, item.name));
                });
            })

            document.querySelector('select[name="periods[has_bank_account]"]')?.addEventListener('change', async e => {
                const has_bank_account = e.target.value
                const bank_name = document.querySelector('[name="periods[bank_name]"]').closest('.form-group')
                const bank_account_name = document.querySelector('[name="periods[bank_account_name]"]').closest('.form-group')
                const bank_account_number = document.querySelector('[name="periods[bank_account_number]"]').closest('.form-group')
                if(has_bank_account == 'Ya')
                {
                    bank_name.classList.remove('d-none')
                    bank_account_name.classList.remove('d-none')
                    bank_account_number.classList.remove('d-none')
                }
                else
                {
                    bank_name.classList.add('d-none')
                    bank_account_name.classList.add('d-none')
                    bank_account_number.classList.add('d-none')
                }
            })

            document.querySelector('select[name="business[is_active]"]')?.addEventListener('change', async e => {
                const has_busniness = e.target.value
                const business_section = document.querySelectorAll('.business-section')
                if(has_busniness == 'Ya')
                {
                    business_section.forEach(el => el.classList.remove('d-none'))
                }
                else
                {
                    business_section.forEach(el => el.classList.add('d-none'))
                }
            })

            document.querySelector('[name=assesment_geo_tag]')?.addEventListener('click', e => {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const latitude = position.coords.latitude;
                            const longitude = position.coords.longitude;

                            document.querySelector('[name="assessments[geo_tag]"]').value = `${latitude},${longitude}`
                            
                            console.log(`Latitude: ${latitude}, Longitude: ${longitude}`);
                        },
                        (error) => {
                            console.error(`Error getting location: ${error.message}`);
                        }
                );
                } else {
                    console.error("Geolocation is not supported by this browser.");
                }
            })

            ctx.on('#crud-form', 'submit', async e => {
                e.preventDefault()

                const formData = new FormData(e.currentTarget)

                await ctx.http.post(ctx.state.endpoint + '/' + ctx.params.id + '/instrument-form', formData)

                ctx.flash("success", "Data Berhasil Disimpan.");

                ctx.redirect(this.config.baseUrl)

                return false;
            })
        })


        const response = await ctx.http.get(ctx.state.endpoint + '/' + ctx.params.id + '/instrument-form')
        const form = response.data.form
        const data = response.data.source
        return await view.render('instruments/form', {...ctx.state, pageAttr: {
            breadcrumbs: [
                {
                    label: 'Daftar Verifikasi',
                    route: '/companion/candidatees'
                }
            ],

            title: 'Isi Instrumen',
            subtitle: 'Isi Instrumen',

            fields: [
                { label: 'NIK', key: 'nik' },
                { label: 'No. KK', key: 'no_kk' },
                { label: 'Nama', key: 'name' },
                { label: 'Kecamatan', key: 'region_name' },
                { label: 'Desa / Kelurahan', key: 'village_name' },
                { label: 'Alamat', key: 'address' },
            ],
        }, baseUrl: this.config.baseUrl, data, form})
    }

}
