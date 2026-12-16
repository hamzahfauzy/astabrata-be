import { isAuthenticated } from "../../libs/functions.js"

export default function villageRoute(route){
    route.add('/village/data-sources', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Data Calon Sasaran'
    }, ['Village/DataSourceController','index'])

    route.add('/village/data-sources/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Calon Sasaran'
    }, ['Village/DataSourceController','show'])

    route.add('/village/candidates', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Identifikasi Awal'
    }, ['Village/CandidateController','index'])
    
    route.add('/village/monitoring', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Monitoring'
    }, ['Village/CandidateController','monitoring'])

    route.add('/village/monitoring/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Monitoring'
    }, ['Village/CandidateController','monitoringDetail'])

    route.add('/village/candidates/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Identifikasi'
    }, ['Village/CandidateController','show'])

    route.add('/village/candidates/:id/identification', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Form Identifikasi Awal'
    }, ['Village/CandidateController','identification'])

    route.add('/village/availabilities', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Ketersediaan'
    }, ['Village/CandidateController','availability'])

    route.add('/village/availabilities/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Ketersediaan'
    }, ['Village/CandidateController','availabilityDetail'])

    route.add('/village/statements', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Administrasi Surat Keterangan'
    }, ['Village/CandidateController','statement'])

    route.add('/village/statements/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Administrasi Surat Keterangan'
    }, ['Village/CandidateController','statementDetail'])

    route.add('/village/submissions', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Pengajuan'
    }, ['Village/SubmissionController','index'])
    
    route.add('/village/submissions/create', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Buat Pengajuan'
    }, ['Village/SubmissionController','create'])

    route.add('/village/submissions/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Pengajuan'
    }, ['Village/SubmissionController','show'])
}