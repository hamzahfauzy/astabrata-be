<?php

namespace App;

use Libraries\Request;
use Libraries\Database as DB;

class DtsenController
{

    private $sandboxUrl = 'https://dtsen.asahankab.go.id/api/sandbox/v1/dtsen-dinsos-keluarga?per_page=100&kode_kelurahan_desa=';
    private $prodUrl = 'https://dtsen.asahankab.go.id/api/v1/dtsen-dinsos-keluarga?per_page=100&kode_kelurahan_desa=';

    function getKeluarga(Request $request)
    {
        $mode = app('dtsen_mode');
        $apiKey = app('dtsen_key');
        $user = $request->user();
        $assignment = DB::table('user_assignment')
                ->select('user_assignment.*, users.name, users.code, users.email, users.username, users.is_active, instances.name instance_name, instances.region_type, CASE WHEN instances.region_type = 0 THEN "Kabupaten Asahan" ELSE instances.region_type END region, regions.name region_name, villages.name village_name')
                ->leftJoin('users','users.id','=','user_assignment.user_id')
                ->leftJoin('instances','instances.id','=','user_assignment.model_id AND user_assignment.model_name = "instances"')
                ->leftJoin('regions','regions.id','=','instances.region_id')
                ->leftJoin('villages','villages.id','=','instances.village_id')
                ->where('user_assignment.user_id','=',$user->id)
                ->first();

        $kodeKelurahanDesa = $request->query('kode_desa');

        return $this->get_data($kodeKelurahanDesa, $apiKey, $mode);
    }

    function get_data($kodeKelurahanDesa, $apiKey, $mode = 'sandbox')
    {
        $url = $mode == 'sandbox' ? $this->sandboxUrl : $this->prodUrl;
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url . $kodeKelurahanDesa,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'X-API-Key: '.$apiKey
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return json_decode($response);
    }

}