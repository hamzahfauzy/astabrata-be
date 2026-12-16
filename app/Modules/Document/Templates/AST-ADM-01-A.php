<?php

/**
 * AST-ADM-01 Bagian A
 * Surat Keterangan Kepala Desa/Lurah
 *
 * Data yang dibutuhkan:
 * $data['government']
 * $data['district']
 * $data['village']
 * $data['village_address']
 * $data['letter_number']
 * $data['head_name']
 * $data['head_position']
 * $data['candidate']
 * $data['preparer']
 * $data['head']
 */

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$candidate = $data['candidate'] ?? [];

$creator = $data['creator'] ?? [];

$government = $data['government'] ?? 'KABUPATEN ASAHAN';
$district = $creator->region_name ?? '';
$village = $creator->village_name ?? '';
$villageAddress = $data['village_address'] ?? '';

$letterNumber = $data['letter_number'] ?? '';


$headName = $creator->leader_name ?? '';
$headPosition = 'Kepala Desa/Lurah';

$preparer = $data['preparer'] ?? [];
$head = $data['head'] ?? [];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Surat Keterangan Kepala Desa/Lurah</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 2cm 2.5cm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #000;
        }

        .header {
            text-align: center;
            line-height: 1.4;
            margin-bottom: 20px;
        }

        .header .government {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header .region {
            font-size: 11pt;
            text-transform: uppercase;
        }

        .header .address {
            font-size: 10pt;
        }

        .header-line {
            border: 0;
            border-top: 2px solid #000;
            margin-top: 12px;
            margin-bottom: 20px;
        }

        .document-title {
            text-align: center;
            margin-bottom: 20px;
        }

        .document-title h3 {
            margin: 0;
            font-size: 13pt;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .document-number {
            margin-top: 4px;
        }

        table.identity {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        table.identity td {
            padding: 4px 2px;
            vertical-align: top;
        }

        table.identity td:first-child {
            width: 34%;
        }

        table.identity td:nth-child(2) {
            width: 3%;
        }

        .statement {
            text-align: justify;
            margin-top: 15px;
            margin-bottom: 45px;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 4px;
        }

        .signature-space {
            height: 75px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }

        .signature-position {
            font-size: 10pt;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="government">
            PEMERINTAH <?= $escape($government) ?>
        </div>

        <div class="region">
            KECAMATAN <?= $escape($district) ?>
        </div>

        <div class="region">
            DESA/KELURAHAN <?= $escape($village) ?>
        </div>

        <div class="address">
            Alamat <?= $escape($villageAddress) ?>
        </div>

        <hr class="header-line">
    </div>

    <div class="document-title">
        <h3>Surat Keterangan</h3>

        <div class="document-number">
            Nomor: _______________________________________
        </div>
    </div>

    <table class="identity">
        <tr>
            <td>Nama Kepala Desa/Lurah</td>
            <td>:</td>
            <td><?= $escape($headName) ?></td>
        </tr>

        <tr>
            <td>Jabatan</td>
            <td>:</td>
            <td><?= $escape($headPosition) ?></td>
        </tr>

        <tr>
            <td>Nama Calon KPM</td>
            <td>:</td>
            <td><?= $escape($candidate->name ?? '') ?></td>
        </tr>

        <tr>
            <td>NIK</td>
            <td>:</td>
            <td><?= $escape($candidate->nik ?? '') ?></td>
        </tr>

        <tr>
            <td>Nomor KK</td>
            <td>:</td>
            <td><?= $escape($candidate->no_kk ?? '') ?></td>
        </tr>

        <tr>
            <td>Tempat Tanggal Lahir</td>
            <td>:</td>
            <td></td>
        </tr>

        <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td></td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td></td>
        </tr>
    </table>

    <div class="statement">
        Menerangkan bahwa yang bersangkutan benar berdomisili
        di wilayah tersebut dan berdasarkan hasil pencarian serta
        identifikasi awal dinyatakan
        <strong>
            LAYAK DIUSULKAN MENGIKUTI PROSES ASTABRATA.
        </strong>

        Surat ini menjadi kelengkapan administrasi dan bukan
        penetapan penerima program atau keputusan graduasi.
    </div>

    <table class="signature-table">
        <tr>
            <td>
                Petugas Penyusun,
            </td>

            <td>
                Kepala Desa/Lurah,
            </td>
        </tr>

        <tr>
            <td class="signature-space"></td>
            <td class="signature-space"></td>
        </tr>

        <tr>
            <td>
                <div class="signature-name">
                    <?= $escape($creator->name ?? '') ?>
                </div>

                <div class="signature-position">
                    <?= $escape($creator->code ?? '') ?>
                </div>
            </td>

            <td>
                <div class="signature-name">
                    <?= $escape($head['name'] ?? $headName) ?>
                </div>

                <div class="signature-position">
                    <?= $escape($creator->leader_id ?? '') ?>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>