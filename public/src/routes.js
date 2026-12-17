import Route from "../src/core/routes.js";
import companionRoute from "./config/routes/companion.js";
import regionRoute from "./config/routes/region.js";
import villageRoute from "./config/routes/villages.js";
import { isAuthenticated, isGuest } from "./libs/functions.js";

// AUTH ROUTE
Route.add("/login", 'views/layouts/auth', isGuest, function(){
    document.title = 'Login'
}, ['AuthController', 'index'])

Route.add("/forget-password", 'views/layouts/auth', isGuest, function(){
    document.title = 'Forget Password'
}, ['AuthController', 'forgetPassword'])

// APP ROUTE

Route.add("/", 'views/layouts/app', isAuthenticated, function(){
    document.title = 'Dashboard'
}, ['IndexController', 'index'])

Route.add('/profile/edit', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Edit Profile'
}, ['IndexController','editProfile'])

Route.add('/profile', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Profile'
}, ['IndexController','profile'])

Route.add('/users', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Pengguna'
}, ['UserController','index'])

Route.add('/users/create', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Buat Pengguna'
}, ['UserController','create'])

Route.add('/users/:id/edit', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Edit Pengguna'
}, ['UserController','edit'])

Route.add('/users/:id', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Detail Pengguna'
}, ['UserController','show'])

Route.add('/roles', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Peran'
}, ['RoleController','index'])

Route.add('/roles/create', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Buat Peran'
}, ['RoleController','create'])

Route.add('/roles/:id/edit', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Edit Peran'
}, ['RoleController','edit'])

Route.add('/roles/:id', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Detail Peran'
}, ['RoleController','show'])

Route.add('/logs', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Log Aktivitas'
}, ['LogController','index'])

Route.add('/logs/:id', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Detail Aktivitas'
}, ['LogController','show'])


// Master Region and Village
Route.add('/master/regions', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Kecamatan'
}, ['Master/RegionController','index'])

Route.add('/master/villages', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Desa / Kelurahan'
}, ['Master/VillageController','index'])

// Master Periods
Route.add('/master/periods', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Periode'
}, ['Master/PeriodController','index'])

Route.add('/master/periods/create', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Input Data Periode'
}, ['Master/PeriodController','create'])

Route.add('/master/periods/:id/edit', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Edit Periode'
}, ['Master/PeriodController','edit'])

// Master Instances
Route.add('/master/instances', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Instansi'
}, ['Master/InstanceController','index'])

Route.add('/master/instances/create', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Input Data Instansi'
}, ['Master/InstanceController','create'])

Route.add('/master/instances/:id/edit', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Edit Instansi'
}, ['Master/InstanceController','edit'])

// Master Assignment
Route.add('/master/assignments', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Penugasan'
}, ['Master/AssignmentController','index'])

Route.add('/master/assignments/create', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Input Data Penugasan'
}, ['Master/AssignmentController','create'])

Route.add('/master/assignments/:id/edit', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Edit Penugasan'
}, ['Master/AssignmentController','edit'])

// Master Data Source
Route.add('/master/data-sources', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Sumber Data'
}, ['Master/DataSourceController','index'])

Route.add('/master/data-sources/create', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Input Sumber Data'
}, ['Master/DataSourceController','create'])

Route.add('/master/data-sources/:id/edit', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Edit Sumber Data'
}, ['Master/DataSourceController','edit'])

Route.add('/master/data-sources/:id', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Detail Sumber Data'
}, ['Master/DataSourceController','show'])

// master data KPM
Route.add('/master/data-source-items', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Daftar KPM'
}, ['Master/DataSourceItemController','index'])

Route.add('/master/data-source-items/:id', 'views/layouts/app', isAuthenticated, () => {
    document.title = 'Detail Daftar KPM'
}, ['Master/DataSourceItemController','show'])

villageRoute(Route)
regionRoute(Route)
companionRoute(Route)

export default Route.getRoutes();