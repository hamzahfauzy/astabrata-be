import companion from "./menus/companion.js"
import region from "./menus/region.js"
import villages from "./menus/villages.js"

export default [
    {
        label: 'Dashboard',
        name:'',
        icon: 'bi bi-grid',
        permissions: ['dashboard.index'],
        route: '/',
        activeState: '/',
        children: []
    },

    {
        label: 'Master',
        name: 'master',
        icon: 'bi bi-folder2-open',
        permissions: [],
        activeState: [
            '/master/regions/*', '/master/villages/*', '/master/instances/*', 
            '/master/educations/*', '/master/periods/*', '/master/assignments/*',
            '/master/data-sources/*','/master/data-source-items/*',
        ],
        children: [
            {label: 'Periode', permissions: ['periods.index'], activeState: '/master/periods/*', route: '/master/periods'},
            {label: 'Sumber Data', permissions: ['data-sources.index'], activeState: '/master/data-sources/*', route: '/master/data-sources'},
            {label: 'Kecamatan', permissions: ['regions.index'], activeState: '/master/regions/*', route: '/master/regions'},
            {label: 'Desa / Kelurahan', permissions: ['villages.index'], activeState: '/master/villages/*', route: '/master/villages'},
            {label: 'Instansi', permissions: ['instances.index'], activeState: '/master/instances/*', route: '/master/instances'},
            {label: 'Penugasan', permissions: ['assignments.index'], activeState: '/master/assignments/*', route: '/master/assignments'},
            {label: 'Daftar KPM', permissions: ['data-sources.lists'], activeState: '/master/data-source-items/*', route: '/master/data-source-items'},
        ]
    },

    ...villages,
    ...region,
    ...companion
    
]