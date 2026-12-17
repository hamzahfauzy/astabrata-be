export default [
    {
        label: 'Usulan Desa/Kelurahan',
        name:'',
        icon: 'bi bi-people',
        permissions: ['instances.region'],
        route: '/region/village-submissions',
        activeState: ['/region/village-submissions','/region/village-submissions/*'],
        children: []
    },
    {
        label: 'Cek Administrasi',
        name:'',
        icon: 'bi bi-pencil-square',
        permissions: ['instances.region'],
        route: '/region/administrations',
        activeState: ['/region/administrations','/region/administrations/*'],
        children: []
    },
    {
        label: 'Daftar Nominatif',
        name:'',
        icon: 'bi bi-people',
        permissions: ['instances.region'],
        route: '/region/nominates',
        activeState: ['/region/nominates','/region/nominates/*'],
        children: []
    },
    {
        label: 'Konsolidasi Usulan',
        name:'',
        icon: 'bi bi-newspaper',
        permissions: ['instances.region'],
        route: '/region/submissions',
        activeState: ['/region/submissions','/region/submissions/*'],
        children: []
    },
    {
        label: 'Monitoring',
        name:'',
        icon: 'bi bi-display',
        permissions: ['instances.region'],
        route: '/region/monitoring',
        activeState: ['/region/monitoring','/region/monitoring/*'],
        children: []
    },
]