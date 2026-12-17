import { isAuthenticated } from "../../libs/functions.js"

export default function regionRoute(route){
    route.add('/region/village-submissions', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Data Usulan Desa/Kelurahan'
    }, ['Region/VillageSubmissionController','index'])

    route.add('/region/village-submissions/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Usulan Desa/Kelurahan'
    }, ['Region/VillageSubmissionController','show'])

    route.add('/region/administrations', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Data Administrasi'
    }, ['Region/AdministrationController','index'])

    route.add('/region/administrations/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Administrasi'
    }, ['Region/AdministrationController','show'])

    route.add('/region/administrations/:id/verification', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Verifikasi'
    }, ['Region/AdministrationController','form'])

    route.add('/region/nominates', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Data Nominasi'
    }, ['Region/NominateController','index'])

    route.add('/region/monitoring', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Monitoring'
    }, ['Region/AdministrationController','monitoring'])

    route.add('/region/monitoring/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Monitoring'
    }, ['Region/AdministrationController','monitoringDetail'])

    route.add('/region/submissions', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Pengajuan'
    }, ['Region/SubmissionController','index'])
    
    route.add('/region/submissions/create', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Buat Pengajuan'
    }, ['Region/SubmissionController','create'])

    route.add('/region/submissions/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Pengajuan'
    }, ['Region/SubmissionController','show'])
}