export default [
    {
        label: 'Data Calon Sasaran',
        name:'',
        icon: 'bi bi-people',
        permissions: ['instances.village'],
        route: '/village/data-sources',
        activeState: ['/village/data-sources','/village/data-sources/*'],
        children: []
    },
    {
        label: 'Identifikasi Awal',
        name:'',
        icon: 'bi bi-pencil-square',
        permissions: ['instances.village'],
        route: '/village/candidates',
        activeState: ['/village/candidates','/village/candidates/*'],
        children: []
    },
    {
        label: 'Adm. Kesediaan',
        name:'',
        icon: 'bi bi-newspaper',
        permissions: ['instances.village'],
        route: '/village/availabilities',
        activeState: ['/village/availabilities','/village/availabilities/*'],
        children: []
    },
    {
        label: 'Adm. Keterangan',
        name:'',
        icon: 'bi bi-card-text',
        permissions: ['instances.village'],
        route: '/village/statements',
        activeState: ['/village/statements','/village/statements/*'],
        children: []
    },
    {
        label: 'Pengajuan',
        name:'',
        icon: 'bi bi-arrow-right',
        permissions: ['instances.village'],
        route: '/village/submissions',
        activeState: ['/village/submissions','/village/submissions/*'],
        children: []
    },
    {
        label: 'Monitoring',
        name:'',
        icon: 'bi bi-display',
        permissions: ['instances.village'],
        route: '/village/monitoring',
        activeState: ['/village/monitoring','/village/monitoring/*'],
        children: []
    },
]