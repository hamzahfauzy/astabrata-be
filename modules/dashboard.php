<?php

use Libraries\Database as DB;
use Libraries\Response;

$user = auth()->user();

$query = DB::table('data_source_items')
                ->select('COUNT(data_source_items.id) total')
                ->leftJoin('data_source_runs','data_source_runs.id','=','data_source_items.data_source_run_id')
                ->leftJoin('data_sources','data_sources.id','=','data_source_runs.data_source_id')
                ->where('data_sources.status', 'ACTIVE')
                ;

$profileSelectField = '
data_source_items.id,
data_source_items.name,
CONCAT(
    LEFT(data_source_items.nik, 4),
    "********",
    RIGHT(data_source_items.nik, 4)
) AS nik,
CONCAT(
    LEFT(data_source_items.no_kk, 4),
    "********",
    RIGHT(data_source_items.no_kk, 4)
) AS no_kk,
data_source_items.region_code,
data_source_items.village_code,
villages.name village_name,
regions.name region_name';
$profiles = DB::table('data_source_items')->select($profileSelectField)
        ->leftJoin('data_source_runs','data_source_runs.id','=','data_source_items.data_source_run_id')
        ->leftJoin('data_sources','data_sources.id','=','data_source_runs.data_source_id')
        ->leftJoin('regions','regions.code','=','data_source_items.region_code')
        ->leftJoin('villages','villages.code','=','data_source_items.village_code')
        ->leftJoin('candidates','candidates.data_source_item_id','=','data_source_items.id')
        ->where('data_sources.status', 'ACTIVE');
$data = [];

if(auth()->can('*'))
{

}

else if(auth()->can('instances.village'))
{
    $assigment = $user->assignment;

    $profileSelectField .= ',
    CASE WHEN candidate_instruments.status THEN candidate_instruments.status,
    candidate_instruments.attachment_url';

    $query = $query->where('data_source_items.region_code','=',$assigment->region_code)
        ->where('data_source_items.village_code','=',$assigment->village_code)
        ;

    $data['totalProfileEligible'] = (clone $query)->leftJoin('candidates','candidates.data_source_item_id','=','data_source_items.id')->leftJoin('candidate_instruments','candidate_instruments.candidate_id','=','candidates.id')->where('candidate_instruments.code','=','AST-KSD-01')->where('candidate_instruments.eligible_next_stage','=',1)->first()?->total;
    $data['totalProfileIdentification'] = (clone $query)->leftJoin('candidates','candidates.data_source_item_id','=','data_source_items.id')->leftJoin('candidate_instruments','candidate_instruments.candidate_id','=','candidates.id')->where('candidate_instruments.code','=','AST-IDI-01')->first()?->total;
    $data['totalProfileRevision'] = (clone $query)->leftJoin('candidates','candidates.data_source_item_id','=','data_source_items.id')->leftJoin('candidate_instruments','candidate_instruments.candidate_id','=','candidates.id')->where('candidate_instruments.code','=','AST-IDI-01')->where('candidate_instruments.eligible_next_stage','=','0')->first()?->total;
    $profiles = $profiles->where('data_source_items.region_code','=',$assigment->region_code)
        ->where('data_source_items.village_code','=',$assigment->village_code)
        ->leftJoin('candidate_instruments','candidate_instruments.candidate_id','=','candidates.id AND candidate_instruments.code = "AST-IDI-01"');
}

$data['totalProfile'] = $query->first()?->total ?? 0;
$data['profiles'] = $profiles->get();

return Response::json(__('Data retrieved.'), $data);