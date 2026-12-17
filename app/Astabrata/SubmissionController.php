<?php

namespace App\Astabrata;

use Libraries\Services\DatabaseService;
use Libraries\Database as DB;
use Libraries\Request;
use Libraries\Response;

class SubmissionController {
    
    public function index(Request $request)
    {
        $query = DB::table('submissions')->select('submissions.*, i_target.name i_target_name, i_creator.name i_creator_name')
                ->leftJoin('instances i_target','i_target.id','=','submissions.instance_target')
                ->leftJoin('instances i_creator','i_creator.id','=','submissions.instance_creator')
                ;

        $lists = (new DatabaseService)->listing($query, [], ['instance_creator','instance_target'], []);

        return [
            'message' => __('data retrieved'),
            ...$lists,
        ];
    }
    
    public function store(Request $request)
    {
        $payload = $request->body();
        $administrative_status = $payload['administrative_status'];
        unset($payload['administrative_status']);
        $id = DB::table('submissions')->insert($payload);
        $data = DB::table('submissions')->where('submissions.id', $id)->first();

        $candidates = DB::table('candidates')
                ->leftJoin('regions','regions.code','=','candidates.region_code')
                ->leftJoin('villages','villages.code','=','candidates.village_code')
                ->leftJoin('(SELECT ci1.*
                            FROM candidate_instruments ci1
                            INNER JOIN (
                                SELECT
                                    candidate_id,
                                    MAX(id) AS last_id
                                FROM candidate_instruments
                                GROUP BY candidate_id
                            ) ci2 ON ci2.last_id = ci1.id) last_instruments','last_instruments.candidate_id','=','candidates.id')->select('candidates.*');

        if($request->query('village_code'))
        {
            $candidates = $candidates->where('village_code', $request->query('village_code'));
        }

        if($request->query('region_code'))
        {
            $candidates = $candidates->where('region_code', $request->query('region_code'));
        }

        if($request->query('code'))
        {
            $candidates = $candidates->where('last_instruments.code', $request->query('code'));
        }

        $candidates = $candidates->where('last_instruments.eligible_next_stage', 1)->where('last_instruments.status', 'publish')->get();

        $bulkInsert = [];
        foreach($candidates as $candidate)
        {
            $bulkInsert[] = [
                'submission_id' => $id,
                'candidate_id' => $candidate->id,
                'administrative_status' => $administrative_status[$candidate->id]
            ];
        }

        DB::table('submission_candidates')->bulkInsert($bulkInsert);

        return Response::json(__('create data success'), $data);
    }
    
    public function show(Request $request)
    {
        $id = $request->params('id');
        $data = DB::table('submissions')
                    ->select('submissions.*, i_target.name i_target_name, i_creator.name i_creator_name')
                    ->leftJoin('instances i_target','i_target.id','=','submissions.instance_target')
                    ->leftJoin('instances i_creator','i_creator.id','=','submissions.instance_creator')
                    ->where('submissions.id', $id)->first();

        $candidates = DB::table('submission_candidates')
                            ->select('submission_candidates.*, candidates.nik, candidates.name, candidates.no_kk, villages.name village_name, villages.id village_id, regions.id region_id, regions.name region_name')
                            ->leftJoin('candidates','candidates.id','=','submission_candidates.candidate_id')
                            ->leftJoin('regions','regions.code','=','candidates.region_code')
                            ->leftJoin('villages','villages.code','=','candidates.village_code')
                            ->where('submission_candidates.submission_id', $id)
                            ->get();

        $ids = array_column($candidates, 'candidate_id');

        $candidate_instruments = DB::table('candidate_instruments')->whereIn('candidate_id', array_values($ids))->get();
        $instruments = [];
        foreach($candidate_instruments as $c_instrument)
        {
            $instruments[$c_instrument->candidate_id][] = $c_instrument;
        }

        foreach($candidates as $d)
        {
            $d->instruments = $instruments[$d->candidate_id] ?? [];
        }

        $data->candidates = $candidates;

        $instrumentConfigs = config('instruments');
        $stage = $request->otherData('stage', false);
        if($stage)
        {
            $data->instrument = $instrumentConfigs[$stage['value']];
        }

        return Response::json(__('data retrieved'), $data);
    }

    static function patchStatus(Request $request){
        $id = $request->params('id');
        $status = $request->body('status');

        DB::table('submissions')->where('id', $id)->update([
            'status' => $request->body('status')
        ]);

        if($status == 'publish')
        {
            $submission = DB::table('submissions')->where('id', $id)->first();
            $instruments = config('instruments');
            $selectedInstrument = $instruments[$submission->code];

            $candidates = DB::table('submission_candidates')
                            ->select('candidates.*')
                            ->leftJoin('candidates', 'candidates.id', '=','submission_candidates.candidate_id')
                            ->where('submission_candidates.submission_id', $id)
                            ->get();

            foreach($candidates as $candidate)
            {
                $candidateInstrument = DB::table('candidate_instruments')->where('code', $submission->code)->where('candidate_id', $candidate->id)->first();
                if(!$candidateInstrument)
                {
                    DB::table('candidate_instruments')
                        ->insert([
                            'candidate_id' => $candidate->id,
                            'code' => $submission->code,
                            'status' => 'publish',
                            'eligible_next_stage' => 1,
                            'created_by' => $request->user()->id,
                            'attachment_url' => $submission->attachment_url
                        ]);
                }

                if(isset($selectedInstrument['lifecycle']['upload']['after_uploaded']) && $selectedInstrument['lifecycle']['upload']['after_uploaded'] == 'trigger_next_stage')
                {
                    $next = $selectedInstrument['next_instrument'];
                    $nextInstrument = DB::table('candidate_instruments')->where('code', $next)->where('candidate_id', $candidate->id)->first();
                    if(!$nextInstrument)
                    {
                        DB::table('candidate_instruments')->insert([
                            'candidate_id' => $candidate->id,
                            'code' => $next,
                            'status' => 'draft',
                            'eligible_next_stage' => 1,
                            'created_by' => $request->user()->id
                        ]);
                    }
                }
            }
        }

    }

}