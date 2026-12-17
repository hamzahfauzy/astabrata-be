export default [
    {
        label: 'Daftar Verifikasi',
        name:'',
        icon: 'bi bi-people',
        permissions: ['instances.companion'],
        route: '/companion/candidates',
        activeState: ['/companion/candidates','/companion/candidates/*'],
        children: []
    },
    {
        label: 'Dukungan RII',
        name:'',
        icon: 'bi bi-people',
        permissions: ['instances.companion'],
        route: '/companion/individial-plans',
        activeState: ['/companion/individial-plans','/companion/individial-plans/*'],
        children: []
    },
    {
        label: 'Pendampingan',
        name:'',
        icon: 'bi bi-pencil-square',
        permissions: ['instances.companion'],
        route: '/companion/mentorings',
        activeState: ['/companion/mentorings','/companion/mentorings/*'],
        children: []
    },
    {
        label: 'Monitoring',
        name:'',
        icon: 'bi bi-display',
        permissions: ['instances.companion'],
        route: '/companion/monitoring',
        activeState: ['/companion/monitoring','/companion/monitoring/*'],
        children: []
    },
]