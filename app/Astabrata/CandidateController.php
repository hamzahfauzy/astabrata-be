<?php

namespace App\Astabrata;

use Libraries\Request;
use Libraries\Database as DB;
use Libraries\Response;
use Libraries\Services\DatabaseService;

class CandidateController {

    public static function config(){
        return [
            'data' => [
                'table' => 'candidates'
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
            'searchable' => ['candidates.name','candidates.nik','candidates.no_kk','regions.name','regions.code','villages.name','villages.code'],
            'filterable' => ['region_code','village_code'],
            'sortable' => [],
        ];
        $query = self::query();
        $selectString = 'candidates.*, regions.name region_name, villages.name village_name, 1 is_identificated, last_instruments.code last_instrument_code';

        $stage = $request->otherData('stage', false);
        if($stage)
        {
            $stageValue = $stage['value'];
            $query = $query->join('candidate_instruments','candidate_instruments.candidate_id','=','candidates.id AND candidate_instruments.code = "'.$stageValue.'"');
            $selectString .= ', candidate_instruments.id instrument_id, candidate_instruments.eligible_next_stage, candidate_instruments.attachment_url, candidate_instruments.status instrument_status';
            // if($stage['value'] == 'AST-IDI-01')
            // {
            // }

            // if($stage['value'] == 'administration')
            // {
            //     $query = $query
            //             ->whereRaw(' EXISTS (SELECT 1 FROM candidate_instrument_attachments WHERE candidate_instrument_attachments.code = "AST-IDI-01" AND candidate_instrument_attachments.instrument_id = candidate_instruments.id AND candidate_instruments.eligible_next_stage = 1 AND candidate_instrument_attachments.attachment_url IS NOT NULL)')
            //             ->leftJoin('candidate_instruments','candidate_instruments.candidate_id','=','candidates.id AND candidate_instruments.code = "AST-IDI-01"')
            //             ->leftJoin('candidate_instrument_attachments adm1','adm1.instrument_id','=','candidate_instruments.id AND adm1.code = "AST-KSD-01"')
            //             ->leftJoin('candidate_instrument_attachments adm2','adm2.instrument_id','=','candidate_instruments.id AND adm2.code = "AST-ADM-01"');
            //     $selectString .= ', adm1.attachment_url is_bersedia, adm2.attachment_url is_keterangan';
            // }
        }
        
        $query = $query->select($selectString);

        $lists = (new DatabaseService)->listing($query, $config['searchable'], $config['filterable'], $config['sortable'], 'candidates.id');

        return [
            'message' => __('data retrieved'),
            ...$lists,
        ];
    }

    static function show(Request $request)
    {
        $id = $request->params('id');
        $data = self::query()->where('candidates.id', $id);

        $selectString = 'candidates.*, regions.name region_name, villages.name village_name, 1 is_identificated';
        if($request->query('village_code'))
        {
            $data = $data->where('village_code', $request->query('village_code'));
        }

        if($request->query('region_code'))
        {
            $data = $data->where('region_code', $request->query('region_code'));
        }

        $stage = $request->otherData('stage', false);
        if($stage)
        {
            if($stage['value'] == 'administration')
            {
                $data = $data->whereRaw(' EXISTS (SELECT 1 FROM candidate_instruments WHERE candidate_instruments.candidate_id = candidates.id AND candidate_instruments.eligible_next_stage = 1 AND candidate_instruments.attachment_url IS NOT NULL)');
            }
        }

        $data = $data->select($selectString)->first();

        if($data)
        {
            $data->metadata = json_decode($data->metadata);
            $instruments = DB::table('candidate_instruments')
                            ->select('candidate_instruments.*, users.name creator_name')
                            ->leftJoin('users','users.id','=','candidate_instruments.created_by')
                            ->where('candidate_instruments.candidate_id', $id)->get();
            $instrumentConfigs = config('instruments');
            foreach($instruments as $instrument)
            {
                $instrument->form_data = json_decode($instrument->form_data ?? "[]");
                $instrument->result = json_decode($instrument->result ?? "[]");
                $instrument->config = $instrumentConfigs[$instrument->code] ?? [];

                $instrument->attachments[$instrument->code] = DB::table('candidate_instrument_attachments')->where('instrument_id', $instrument->id)->get();

            }

            $data->instruments = $instruments;
        }

        return Response::json(__('data retrieved'), $data ?? []);
    }

    static function query(){
        return DB::table('candidates')
                ->leftJoin('regions','regions.code','=','candidates.region_code')
                ->leftJoin('villages','villages.code','=','candidates.village_code')
                ->leftJoin('(SELECT candidate_id, code, eligible_next_stage, result, status FROM candidate_instruments ORDER BY id DESC LIMIT 1) last_instruments','last_instruments.candidate_id','=','candidates.id');
    }

    static function submissionCandidates(Request $request){
        $data = self::query()->select('candidates.*');

        if($request->query('village_code'))
        {
            $data = $data->where('village_code', $request->query('village_code'));
        }

        if($request->query('region_code'))
        {
            $data = $data->where('region_code', $request->query('region_code'));
        }

        if($request->query('instrument_code'))
        {
            $data = $data->where('last_instruments.code', $request->query('instrument_code'));
        }

        $data = $data->where('last_instruments.eligible_next_stage', 1)->where('last_instruments.status', 'publish')->get();

        if($data)
        {
            $ids = array_column($data, 'id');
    
            $candidate_instruments = DB::table('candidate_instruments')->whereIn('candidate_id', array_values($ids))->get();
            $instruments = [];
            foreach($candidate_instruments as $c_instrument)
            {
                $instruments[$c_instrument->candidate_id][] = $c_instrument;
            }
    
            foreach($data as $d)
            {
                $d->instruments = $instruments[$d->id] ?? [];
            }
        }



        return Response::json(__('data retrieved'), $data ?? []);
    }

}