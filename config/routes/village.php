<?php

use Libraries\Request;
use Libraries\Route;

Route::get('/village/data-sources', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['data_source_items.village_code' => $user->assignment->village_code]);
}, [\App\Master\DataSourceItemController::class, 'index']);

Route::get('/village/data-sources/{id}', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['data_source_items.village_code' => $user->assignment->village_code]);
}, [\App\Master\DataSourceItemController::class, 'show']);

Route::get('/village/candidates', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['village_code' => $user->assignment->village_code]);
     $request->setOtherData('stage', ['value' => 'AST-IDI-01']);
}, [\App\Astabrata\CandidateController::class, 'index']);

Route::get('/village/candidates/submission', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['village_code' => $user->assignment->village_code]);
}, [\App\Astabrata\CandidateController::class, 'submissionCandidates']);

Route::get('/village/candidates/{id}', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery([
        'village_code' => $user->assignment->village_code
    ]);
}, [\App\Astabrata\CandidateController::class, 'show']);

Route::get('/village/candidates/{id}/identification', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->setQuery(['code' => 'AST-IDI-01']);
}, [\App\Astabrata\InstrumentController::class, 'load']);

Route::post('/village/candidates/{id}/identification', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->setQuery(['code' => 'AST-IDI-01']);
}, [\App\Astabrata\InstrumentController::class, 'create']);

Route::patch('/village/candidates/{id}/publish', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->mergeBody(['status' => 'publish']);
}, [\App\Astabrata\InstrumentController::class, 'patchStatus']);

Route::post('/village/candidates/{id}/upload', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->setQuery(['code' => 'AST-IDI-01']);
}, [\App\Astabrata\InstrumentController::class, 'upload']);

Route::get('/village/availabilities', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['village_code' => $user->assignment->village_code]);
    $request->setOtherData('stage', ['value' => 'AST-KSD-01']);
}, [\App\Astabrata\CandidateController::class, 'index']);

Route::get('/village/availabilities/{id}', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery([
        'village_code' => $user->assignment->village_code
    ]);
    $request->setOtherData('stage', ['value' => 'AST-KSD-01']);
}, [\App\Astabrata\CandidateController::class, 'show']);

Route::post('/village/availabilities/{id}/upload', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->setQuery(['code' => 'AST-KSD-01']);
}, [\App\Astabrata\InstrumentController::class, 'upload']);

Route::patch('/village/availabilities/{id}/publish', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->mergeBody(['status' => 'publish']);
}, [\App\Astabrata\InstrumentController::class, 'patchStatus']);

Route::get('/village/statements', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['village_code' => $user->assignment->village_code]);
    $request->setOtherData('stage', ['value' => 'AST-ADM-01-A']);
}, [\App\Astabrata\CandidateController::class, 'index']);

Route::get('/village/statements/{id}', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery([
        'village_code' => $user->assignment->village_code
    ]);
    $request->setOtherData('stage', ['value' => 'AST-ADM-01-A']);
}, [\App\Astabrata\CandidateController::class, 'show']);

Route::post('/village/statements/{id}/upload', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->setQuery(['code' => 'AST-ADM-01-A']);
}, [\App\Astabrata\InstrumentController::class, 'upload']);

Route::patch('/village/statements/{id}/publish', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->mergeBody(['status' => 'publish']);
}, [\App\Astabrata\InstrumentController::class, 'patchStatus']);

Route::get('/village/submissions', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['instance_creator' => $user->assignment->instance_id]);
}, [\App\Astabrata\SubmissionController::class, 'index']);

Route::post('/village/submissions', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->mergeBody([
        'instance_creator' => $user->assignment->village_instance_id,
        'instance_target' => $user->assignment->region_instance_id,
        'created_by' => $user->id,
    ]);
    // $request->setOtherData('village_code', ['value' => $user->assignment->village_code]);
}, [\App\Astabrata\SubmissionController::class, 'store']);

Route::get('/village/submissions/{id}', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['data_source_items.village_code' => $user->assignment->village_code]);
    $request->setOtherData('stage', ['value' => 'AST-ADM-01-B']);
}, [\App\Astabrata\SubmissionController::class, 'show']);

Route::post('/village/submissions/{id}/upload', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->setQuery(['code' => 'AST-ADM-01-B']);
}, [\App\Astabrata\InstrumentController::class, 'submissionUpload']);

Route::patch('/village/submissions/{id}/publish', isAuthenticated(), permissionMiddleware('instances.village'), function(Request $request){
    $request->mergeBody(['status' => 'publish']);
}, [\App\Astabrata\SubmissionController::class, 'patchStatus']);

// Route::get('/village/candidates/{id}/identification/print', isAuthenticatedUrl(), permissionMiddleware('instances.village'), function(Request $request){
//     $request->setQuery(['code' => 'AST-IDI-01']);
// }, [\App\Astabrata\CandidateController::class, 'print']);