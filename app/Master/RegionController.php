<?php

namespace App\Master;

use Libraries\Database as DB;
use Libraries\Request;
use Libraries\Response;
use Libraries\Services\DatabaseService;

class RegionController {

    public function index(Request $request){

        $config = [
            'searchable' => ['regions.name','regions.code'],
            'filterable' => [],
            'sortable' => [],
        ];
        $query = DB::table('regions')->select('regions.*');

        $lists = (new DatabaseService)->listing($query, $config['searchable'], $config['filterable'], $config['sortable']);

        return [
            'message' => __('data retrieved'),
            ...$lists,
        ];
    }

    public function get(){
        $data = DB::table('regions')->select('regions.*')->get();

        return Response::json(
            __('regions data retrieved'),
            $data
        );
    }
}