<?php

namespace App\Master;
use Libraries\Database as DB;
use Libraries\Request;
use Libraries\Response;
use Libraries\Services\DatabaseService;

class VillageController {

    public function index(Request $request){

        $config = [
            'searchable' => ['regions.name','villages.name','villages.code'],
            'filterable' => [],
            'sortable' => [],
        ];
        $query = DB::table('villages')->select('villages.*, regions.name region_name')->leftJoin('regions','regions.id','=','villages.region_id');

        $lists = (new DatabaseService)->listing($query, $config['searchable'], $config['filterable'], $config['sortable']);

        return [
            'message' => __('data retrieved'),
            ...$lists,
        ];
    }

    function findByRegionId(){
        $id = request()->params('id');
        $data = DB::table('villages')->select('villages.*')->where('region_id','=',$id)->get();

        return Response::json(
            __('villages data retrieved'),
            $data
        );
    }
    
    function findByRegionName(){
        $name = request()->params('name');
        $data = DB::table('villages')->select('villages.*')->leftJoin('regions','regions.id','=','villages.region_id')->where('regions.name','=',$name)->get();

        return Response::json(
            __('villages data retrieved'),
            $data
        );
    }

}