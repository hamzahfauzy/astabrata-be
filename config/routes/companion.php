<?php

use Libraries\Request;
use Libraries\Route;
use Libraries\Database as DB;

Route::get('/companion/candidates', isAuthenticated(), permissionMiddleware('instances.companion'), function(Request $request){
    $user = $request->user();
    $request->setQuery(['region_code' => $user->assignment->region_code]);
     $request->setOtherData('stage', ['value' => 'AST-PPSE-01']);
}, [\App\Astabrata\CandidateController::class, 'index']);

Route::get('/companion/candidates/{id}', isAuthenticated(), permissionMiddleware('instances.companion'), function(Request $request){
    $user = $request->user();
    $request->setQuery([
        'region_code' => $user->assignment->region_code
    ]);
    $request->setOtherData('stage', ['value' => 'AST-PPSE-01']);
}, [\App\Astabrata\CandidateController::class, 'show']);

Route::post('/companion/candidates/{id}/upload', isAuthenticated(), permissionMiddleware('instances.companion'), function(Request $request){
    $request->setQuery(['code' => 'AST-PPSE-01']);
}, [\App\Astabrata\InstrumentController::class, 'upload']);

Route::get('/companion/candidates/{id}/instrument-form', isAuthenticated(), permissionMiddleware('instances.companion'), function(Request $request){
    $request->setQuery(['code' => 'AST-PPSE-01']);
}, [\App\Astabrata\InstrumentController::class, 'load']);

Route::post('/companion/candidates/{id}/instrument-form', isAuthenticated(), permissionMiddleware('instances.companion'), function(Request $request){
    $request->setQuery(['code' => 'AST-PPSE-01']);
    $candidate = DB::table('candidates')->where('data_source_item_id', $request->params('id'))->first();
    $request->mergeBody(['candidate_id' => $candidate->id, 'code' => 'AST-PPSE-01']);
}, [\App\Astabrata\InstrumentController::class, 'create']);


Route::patch('/companion/candidates/{id}/publish', isAuthenticated(), permissionMiddleware('instances.companion'), function(Request $request){
    $request->mergeBody(['status' => 'publish']);
}, [\App\Astabrata\InstrumentController::class, 'patchStatus']);