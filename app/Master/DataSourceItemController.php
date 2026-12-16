<?php

namespace App\Master;

use Libraries\Request;
use Libraries\Database as DB;
use Libraries\Response;
use Libraries\Services\DatabaseService;

class DataSourceItemController {

    public static function config(){
        return [
            'data' => [
                'table' => 'data_source_items'
            ],
            
            'actions' => [
                'index' => function(Request $request){
                    return self::index($request);
                },
                'show' => function(Request $request){
                    return self::show($request);
                }
                // index, store, update, destroy, show
            ]
        ];
    }

    static function index(Request $request){

        $config = [
            'searchable' => ['data_source_items.name','data_source_items.nik','data_source_items.no_kk','regions.name','regions.code','villages.name','villages.code'],
            'filterable' => ['data_source_id'=>'data_source_id','data_source_items.region_code','data_source_items.village_code'],
            'sortable' => [],
        ];
        $query = self::query();

        if(!$request->query('data_source_id'))
        {
            $getActiveDataSource = DB::table('data_sources')->select('id')->where('status','ACTIVE')->first();
            $query = $query->where('data_sources.id','=',$getActiveDataSource->id);
        }
        else
        {
            $dataSourceId = $request->query('data_source_id');
            $query = $query->where('data_sources.id','=',$dataSourceId);
        }

        $lists = (new DatabaseService)->listing($query, $config['searchable'], $config['filterable'], $config['sortable'], 'data_source_items.id');

        return [
            'message' => __('data retrieved'),
            ...$lists,
        ];
    }

    static function show(Request $request)
    {
        $id = $request->params('id');
        $data = self::query()->where('data_source_items.id', $id);

        if($request->query('village_code'))
        {
            $data = $data->where('data_source_items.village_code', $request->query('village_code'));
        }

        if($request->query('region_code'))
        {
            $data = $data->where('data_source_items.region_code', $request->query('region_code'));
        }

        $data = $data->first();

        if($data)
        {
            $data->metadata = json_decode($data->metadata);
        }

        return Response::json(__('data retrieved'), $data ?? []);
    }

    static function query(){
        return DB::table('data_source_items')
                ->select('data_source_items.*, data_sources.id data_source_id, regions.name region_name, villages.name village_name, CASE WHEN candidates.nik THEN 1 ELSE 0 END is_identificated')
                ->leftJoin('data_source_runs','data_source_runs.id','=','data_source_items.data_source_run_id')
                ->leftJoin('data_sources','data_sources.id','=','data_source_runs.data_source_id')
                ->leftJoin('regions','regions.code','=','data_source_items.region_code')
                ->leftJoin('candidates','candidates.nik','=','data_source_items.nik')
                ->leftJoin('villages','villages.code','=','data_source_items.village_code');
    }

}