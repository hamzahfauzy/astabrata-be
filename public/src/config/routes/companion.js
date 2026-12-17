import { isAuthenticated } from "../../libs/functions.js"

export default function companionRoute(route){
    route.add('/companion/candidates', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Data Usulan Desa/Kelurahan'
    }, ['Companion/CandidateController','index'])

    route.add('/companion/candidates/:id', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Detail Usulan Desa/Kelurahan'
    }, ['Companion/CandidateController','show'])

    route.add('/companion/candidates/:id/instrument-form', 'views/layouts/app', isAuthenticated, () => {
        document.title = 'Isi Instrumen'
    }, ['Companion/CandidateController','form'])
}