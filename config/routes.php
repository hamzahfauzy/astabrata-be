<?php

use Libraries\Request;
use Libraries\Route;

/**
 * How to use
 * 
 * Route::{method}({path}, ...{handlers})
 * 
 * example 1
 * Route::get('/', 'modules/index')
 * 
 * example 2 : not cacheable
 * Route::get('/', function(\Libraries\Request $request){ return 'Hello World';})
 * 
 * example 3
 * Route::get('/', [\App\Controllers\IndexController::class, 'index'])
 * 
 * example 4
 * Route::get('/', isAuthenticated(), 'modules/index')
 */

Route::get('/', 'modules/index');

Route::post('/login', validate('modules/auth/validation/login'), 'modules/auth/actions/login');
Route::post('/register', validate('modules/auth/validation/register'), 'modules/auth/actions/register');
Route::get('/me', isAuthenticated(), 'modules/auth/actions/me');
Route::put('/me', isAuthenticated(), validate('modules/auth/validation/update-profile'), 'modules/auth/actions/update-profile');
Route::get('/dashboard', isAuthenticated(), 'modules/dashboard');

/**
 * Alternate Code
 * Route::crud('/roles', [\App\RoleController::class, 'config']); // config was static
 * Route::crud('/roles', function(){
 *    return [
 *      'data' => [
 *        'table' => 'roles'
 *      ]
 *    ];
 * });
 */
Route::crud('/roles', 'modules/roles/config', 'roles.', isAuthenticated());
Route::crud('/permissions', 'modules/permissions/config', 'permissions.', isAuthenticated());
Route::crud('/users', 'modules/users/config', 'users.', isAuthenticated());
Route::crud('/logs', 'modules/logs/config', 'logs.', isAuthenticated());

// master
Route::get('/master/instances/get', isAuthenticated(), permissionMiddleware('instances.index'), [\App\Master\InstanceController::class, 'get']);

Route::crud('/master/instances', [\App\Master\InstanceController::class, 'config'], 'instances.', isAuthenticated());
Route::crud('/master/periods', [\App\Master\PeriodController::class, 'config'], 'periods.', isAuthenticated());
Route::crud('/master/assignments', [\App\Master\AssignmentController::class, 'config'], 'assignments.', isAuthenticated());

Route::get('/master/data-sources', isAuthenticated(), permissionMiddleware('data-sources.index'), [\App\Master\DataSourceController::class, 'index']);
Route::post('/master/data-sources', isAuthenticated(), permissionMiddleware('data-sources.store'), [\App\Master\DataSourceController::class, 'create']);
Route::put('/master/data-sources/{id}', isAuthenticated(), permissionMiddleware('data-sources.show'), [\App\Master\DataSourceController::class, 'update']);
Route::get('/master/data-sources/{id}', isAuthenticated(), permissionMiddleware('data-sources.show'), [\App\Master\DataSourceController::class, 'show']);
// Route::delete('/master/data-sources/{id}', isAuthenticated(), permissionMiddleware('data-sources.destroy'), [\App\Master\DataSourceController::class, 'destroy']);
Route::get('/master/data-sources/{id}/download-source', isAuthenticatedUrl(), permissionMiddleware('data-sources.show'), [\App\Master\DataSourceController::class, 'downloadSource']);
Route::post('/master/data-sources/{id}/run', isAuthenticated(), permissionMiddleware('data-sources.run'), [\App\Master\DataSourceController::class, 'run']);
Route::patch('/master/data-sources/{id}/activate', isAuthenticated(), permissionMiddleware('data-sources.activate'), [\App\Master\DataSourceController::class, 'activate']);
Route::get('/master/data-sources/{id}/runs', isAuthenticated(), permissionMiddleware('data-sources.runs'), [\App\Master\DataSourceController::class, 'runs']);
Route::get('/master/data-source-runs/{runId}', isAuthenticated(), permissionMiddleware('data-sources.run-detail'), [\App\Master\DataSourceController::class, 'runDetail']);

Route::get('/master/villages', isAuthenticated(), permissionMiddleware('villages.index'), [\App\Master\VillageController::class, 'index']);
Route::get('/master/villages/find-by-region-name/{name}', isAuthenticated(), permissionMiddleware('villages.index'), [\App\Master\VillageController::class, 'findByRegionName']);
Route::get('/master/villages/find-by-region-id/{id}', isAuthenticated(), permissionMiddleware('villages.index'), [\App\Master\VillageController::class, 'findByRegionId']);

Route::get('/master/educations/get', isAuthenticated(), 'modules/educations/get');

Route::get('/master/regions/get', isAuthenticated(), [\App\Master\RegionController::class, 'index']);
Route::get('/master/regions', isAuthenticated(), permissionMiddleware('regions.index'), [\App\Master\RegionController::class, 'get']);

Route::get('/master/data-source-items', isAuthenticated(), permissionMiddleware('data-source-items.index'), [\App\Master\DataSourceItemController::class, 'index']);
Route::get('/master/data-source-items/{id}', isAuthenticated(), permissionMiddleware('data-source-items.show'), [\App\Master\DataSourceItemController::class, 'show']);

Route::get('/instruments/{id}/print', isAuthenticatedUrl(), [\App\Astabrata\InstrumentController::class, 'print']);
Route::get('/instruments/{id}/download', isAuthenticatedUrl(), [\App\Astabrata\InstrumentController::class, 'download']);

Route::get('/instruments/{id}/submission-print', isAuthenticatedUrl(), [\App\Astabrata\InstrumentController::class, 'submissionPrint']);
Route::get('/instruments/{id}/submission-download', isAuthenticatedUrl(), [\App\Astabrata\InstrumentController::class, 'submissionDownload']);

// Route::get('/dtsen/get-keluarga', isAuthenticated(), permissionMiddleware('dtsen.get-keluarga'), [\App\DtsenController::class, 'getKeluarga']);

require 'routes/village.php';
require 'routes/region.php';
require 'routes/companion.php';