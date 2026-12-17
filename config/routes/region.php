<?php

use Libraries\Request;
use Libraries\Route;
use Libraries\Database as DB;

Route::get('/region/village-submissions', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['instance_target' => $user->assignment->instance_id]);
}, [\App\Astabrata\SubmissionController::class, 'index']);

Route::get('/region/village-submissions/{id}', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['instance_target' => $user->assignment->instance_id]);
    $request->setOtherData('stage', ['value' => 'AST-ADM-01-B']);
}, [\App\Astabrata\SubmissionController::class, 'show']);

Route::get('/region/candidates', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['region_code' => $user->assignment->region_code]);
    $request->setOtherData('stage', ['value' => 'AST-ADM-01-F']);
}, [\App\Astabrata\CandidateController::class, 'index']);

Route::get('/region/candidates/submission', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['region_code' => $user->assignment->region_code]);
}, [\App\Astabrata\CandidateController::class, 'submissionCandidates']);

Route::get('/region/candidates/{id}', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['region_code' => $user->assignment->region_code]);
}, [\App\Astabrata\CandidateController::class, 'show']);

Route::get('/region/candidates/{id}/verification', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $request->setQuery(['code' => 'AST-ADM-01-F']);
}, [\App\Astabrata\InstrumentController::class, 'load']);

Route::post('/region/candidates/{id}/verification', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $request->setQuery(['code' => 'AST-ADM-01-F']);
    $candidate = DB::table('candidates')->where('data_source_item_id', $request->params('id'))->first();
    $request->mergeBody(['candidate_id' => $candidate->id, 'code' => 'AST-ADM-01-F']);
}, [\App\Astabrata\InstrumentController::class, 'create']);


Route::patch('/region/candidates/{id}/publish', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $request->mergeBody(['status' => 'publish']);
}, [\App\Astabrata\InstrumentController::class, 'patchStatus']);

Route::post('/region/candidates/{id}/upload', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $request->setQuery(['code' => 'AST-ADM-01-F']);
}, [\App\Astabrata\InstrumentController::class, 'upload']);

Route::get('/region/nominates', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['region_code' => $user->assignment->region_code, 'candidate_instruments.status' => 'publish']);
    $request->setOtherData('stage', ['value' => 'AST-ADM-01-F']);
}, [\App\Astabrata\CandidateController::class, 'index']);

Route::get('/region/submissions', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['instance_creator' => $user->assignment->instance_id]);
}, [\App\Astabrata\SubmissionController::class, 'index']);

Route::post('/region/submissions', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $user = $request->user();
    $instanceTarget = DB::table('instances')->where('name', 'Astabrata')->first();
    $request->mergeBody([
        'instance_creator' => $user->assignment->region_instance_id,
        'instance_target' => $instanceTarget->id,
        'created_by' => $user->id,
    ]);
}, [\App\Astabrata\SubmissionController::class, 'store']);

Route::get('/region/submissions/{id}', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['data_source_items.region_code' => $user->assignment->region_code]);
    $request->setOtherData('stage', ['value' => 'AST-ADM-01-D']);
}, [\App\Astabrata\SubmissionController::class, 'show']);

Route::post('/region/submissions/{id}/upload', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $request->setQuery(['code' => 'AST-ADM-01-D']);
}, [\App\Astabrata\InstrumentController::class, 'submissionUpload']);

Route::patch('/region/submissions/{id}/publish', isAuthenticated(), permissionMiddleware('instances.region'), function(Request $request){
    $request->mergeBody(['status' => 'publish']);
}, [\App\Astabrata\SubmissionController::class, 'patchStatus']);