<?php

$e = static fn($value) => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$candidate = $data['candidate'] ?? [];

$name = $candidate->name ?? '';
$nik = $candidate->nik ?? '';
$noKK = $candidate->no_kk ?? '';
$address = $candidate->address ?? '';
$village = $candidate->village_name ?? '';
$district = $candidate->region_name ?? '';

$statementDate = $data['statement_date'] ?? date('d/m/Y');
$statementPlace = $data['statement_place'] ?? $data['creator']->instance_name;

$witness = $data['witness'] ?? [];
$declarant = $data['declarant'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AST-KSD-01 - Surat Pernyataan Kesediaan</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 20mm 20mm;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10pt;
            line-height: 1.5;
            color: #000;
        }

        .document-title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 28px;
            text-transform: uppercase;
        }

        .intro {
            margin-bottom: 12px;
        }

        table.identity {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        table.identity td {
            padding: 5px 7px;
            border: 1px solid #555;
            vertical-align: top;
        }

        table.identity td:first-child {
            width: 34%;
            font-weight: bold;
            background: #f1f1f1;
        }

        .statement {
            text-align: justify;
            margin-bottom: 8px;
        }

        ul {
            margin-top: 5px;
            margin-bottom: 12px;
            padding-left: 24px;
        }

        li {
            margin-bottom: 0px;
            text-align: justify;
        }

        .closing {
            text-align: justify;
            margin-top: 10px;
        }

        table.signatures {
            width: 100%;
            border-collapse: collapse;
            margin-top: 35px;
            page-break-inside: avoid;
        }

        table.signatures td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 5px;
        }

        .signature-space {
            height: 90px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }

        .signature-position {
            font-size: 9pt;
        }
    </style>
</head>

<body>

    <div class="document-title">
        Surat Pernyataan Kesediaan Mengikuti Proses ASTABRATA
    </div>

    <p class="intro">
        Yang bertanda tangan di bawah ini:
    </p>

    <table class="identity">
        <tr>
            <td>Nama</td>
            <td><?= $e($name) ?></td>
        </tr>
        <tr>
            <td>NIK</td>
            <td><?= $e($nik) ?></td>
        </tr>
        <tr>
            <td>Nomor KK</td>
            <td><?= $e($noKK) ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><?= $e($address) ?></td>
        </tr>
        <tr>
            <td>Desa/Kelurahan</td>
            <td><?= $e($village) ?></td>
        </tr>
        <tr>
            <td>Kecamatan</td>
            <td><?= $e($district) ?></td>
        </tr>
    </table>

    <p class="statement">
        Dengan ini menyatakan bersedia mengikuti proses ASTABRATA
        Kabupaten Asahan sesuai ketentuan yang berlaku dan:
    </p>

    <ul>
        <li>
            memberikan informasi dan dokumen yang benar serta relevan;
        </li>
        <li>
            mengikuti asesmen, penyusunan RII, intervensi dan atau
            rujukan, pendampingan, monitoring, dan evaluasi sesuai kebutuhan;
        </li>
        <li>
            menyampaikan perubahan kondisi keluarga yang berpengaruh
            terhadap proses dan tindak lanjut;
        </li>
        <li>
            memahami bahwa keikutsertaan tidak menjamin memperoleh
            program tertentu dan tidak otomatis menjadi keputusan
            graduasi atau penghentian bantuan sosial.
        </li>
    </ul>

    <p class="closing">
        Pernyataan ini dibuat dengan sadar dan tanpa paksaan untuk
        digunakan sebagai kelengkapan administrasi ASTABRATA.
    </p>

    <table class="signatures">
        <tr>
            <td>
                <br>
                Saksi<br>
                Petugas ASTABRATA Desa/Kelurahan,

                <br><br><br><br><br><br>

                <div class="signature-name">
                    <?= $e($data['creator']->name ?? '') ?>
                </div>

                <div class="signature-position">
                    <?= $e($data['creator']->code ?? '') ?><br>
                </div>
            </td>

            <td>
                <?= $e($statementPlace) ?>, <?= $e($statementDate) ?><br>
                <br>

                Yang Membuat Pernyataan<br>
                <br>
                <br>
                [Materai]
                <br>
                <br>
                <br>

                <div class="signature-name">
                    <?= $e($declarant['name'] ?? $name) ?>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
