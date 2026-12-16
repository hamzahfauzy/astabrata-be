<?php

use Libraries\Request;
use Libraries\Database as DB;
use Libraries\Services\DatabaseService;

return [
    'data' => [
        'table' => 'request_logs',
        'searchable' => [
            'method', 'url', 'status_code','payload','ip_address'
        ],
        'filterable' => [
            // 'is_active'
        ],
        'list'  => [
            'id', 'request_id', 'log_type', 'method', 'url', 'status_code', 'payload', 'ip_address', 'duration', 'created_at'
        ],
        'view'  => [
            'id', 'request_id', 'log_type', 'method', 'url', 'status_code', 'payload', 'ip_address', 'duration', 'created_at'
        ],
    ],
    
    'actions' => [
        'index' => function(Request $request){
            $config = $request->otherData('crudConfig');
            $query = DB::table($config['table'])->select($config['list'])
                ->where('url', 'NOT LIKE','%/logs%')
                ->where('url', 'NOT LIKE','%/me%');

            $lists = (new DatabaseService)->listing($query, $config['searchable'], $config['filterable'], $config['sortable']);

            return [
                'message' => __('data retrieved'),
                ...$lists,
            ];
        }
        // 'index' => 'modules/users/index'
        // index, store, update, destroy, show
    ]
];