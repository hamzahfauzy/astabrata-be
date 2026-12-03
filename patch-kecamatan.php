<?php

$data = file_get_contents("https://api.kodewilayah.web.id/districts/1209");
$data = json_decode($data, true);

$sql = "UPDATE villages JOIN regions ON regions.id = villages.region_id SET villages.code = :code WHERE villages.name = :name AND regions.code = :re_code;";
$sqlResult = "";

foreach($data['data'] as $d)
{
    $dataKelurahan = file_get_contents("https://api.kodewilayah.web.id/villages/".$d['code']);
    $dataKelurahan = json_decode($dataKelurahan, true);

    foreach($dataKelurahan['data'] as $kel)
    {
        $result = str_replace(":code", "'$kel[code]'", $sql);
        $result = str_replace(":name", "'$kel[name]'", $result);
        $result = str_replace(":re_code", "'$d[code]'", $result);
    
        $sqlResult .= $result;
    }
    
}

echo $sqlResult;