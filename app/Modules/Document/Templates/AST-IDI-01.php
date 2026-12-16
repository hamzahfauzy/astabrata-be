<?php

declare(strict_types=1);

$e = static fn ($value) => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 15mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10pt;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h3 {
            margin: 0;
            font-size: 14pt;
        }

        .header p {
            margin: 5px 0 0;
        }

        h4 {
            text-align: center;
            margin: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td, th {
            border: 1px solid #333;
            padding: 6px;
            vertical-align: top;
        }

        .no-border td {
            border: none;
            padding: 4px;
        }

        .signature {
            margin-top: 40px;
            width: 100%;
        }

        .signature td {
            border: none;
            text-align: center;
            width: 50%;
        }
    </style>
</head>

<body>

    <div class="header">
        <h3>PEMERINTAH KABUPATEN ASAHAN</h3>
        <p>PELAKSANAAN PROGRAM ASTABRATA</p>
    </div>

    <h4>
        MATRIKS PENCARIAN DAN IDENTIFIKASI AWAL SASARAN KPM
    </h4>

    <table class="no-border">
        <tr>
            <td>
                <table class="no-border">
                    <tr>
                        <td width="40%" style="font-weight: bold;">Nama Calon KPM</td>
                        <td>: <?= $e($data['name'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Nomor KK</td>
                        <td>: <?= $e($data['no_kk'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Desa/Kelurahan</td>
                        <td>: <?= $e($data['village_name'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Program Perlindungan Sosial</td>
                        <td>: <?= $e($data['social_protection_program'] ?? '') ?></td>
                    </tr>
                </table>
            </td>
            <td>
                <table class="no-border">
                    <tr>
                        <td width="40%" style="font-weight: bold;">NIK</td>
                        <td>: <?= $e($data['nik'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Alamat</td>
                        <td>: <?= $e($data['address'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Kecamatan</td>
                        <td>: <?= $e($data['region_name'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Tanggal Identifikasi</td>
                        <td>: <?= $e($data['identification_date'] ?? '') ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="7%">No</th>
                <th width="48%">Kriteria</th>
                <th width="25%">Hasil</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $criteria = [
                1 => 'Terdaftar dalam DTSEN',
                2 => 'KPM program perlindungan sosial',
                3 => 'Berdomisili di Kabupaten Asahan',
                4 => 'Memiliki usaha produktif',
                5 => 'Memiliki pekerjaan atau penghasilan',
                6 => 'Memiliki keterampilan produktif',
                7 => 'Memiliki aset produktif',
                8 => 'Memiliki potensi pendapatan lainnya',
                9 => 'Kesimpulan potensi produktif',
                10 => 'Bersedia mengikuti proses ASTABRATA',
            ];
            ?>

            <?php foreach ($criteria as $number => $label): ?>
                <tr>
                    <td><?= $number ?></td>
                    <td><?= $e($label) ?></td>
                    <td>
                        <?= $e($data["criterion_{$number}"] ?? '') ?>
                    </td>
                    <td></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>
        <strong>Hasil Identifikasi:</strong>
        <?= $e($data['identification_result'] ?? '') ?>
    </p>

    <p>
        <strong>Alasan atau Keterangan Faktual:</strong>
        <br>
        <?= nl2br($e($data['factual_reason'] ?? '')) ?>
    </p>

    <p>
        <strong>Tindak Lanjut:</strong>
        <br>
        <?= nl2br($e($data['follow_up'] ?? '')) ?>
    </p>

    <table class="signature">
        <tr>
            <td>
                &nbsp;<br>
                <b>Petugas ASTABRATA Desa/Kelurahan</b>
                <br><br><br><br>
                (<?= $e($data['creator']->name ?? '') ?>)
            </td>
            <td>
                Mengetahui<br>
                <b>Kepala Desa/Lurah</b>
                <br><br><br><br>
                (<?= $e($data['creator']->leader_name ?? '') ?>)
            </td>
        </tr>
    </table>

</body>
</html>