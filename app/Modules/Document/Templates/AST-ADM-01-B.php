
<?php

/**
 * AST-ADM-01 Bagian B
 * Surat Pengantar Desa/Kelurahan kepada Camat
 *
 * Data:
 * $data['government']
 * $data['district']
 * $data['village']
 * $data['village_address']
 * $data['letter_number']
 * $data['attachment']
 * $data['letter_date']
 * $data['recipient_district']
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

$government = $data['government'] ?? 'KABUPATEN ASAHAN';
$district = $data['district'] ?? '';
$village = $data['village'] ?? '';
$villageAddress = $data['village_address'] ?? '';

$letterNumber = $data['letter_number'] ?? '';
$attachment = $data['attachment'] ?? 'Satu berkas';
$letterDate = $data['letter_date'] ?? '';
$recipientDistrict = $data['recipient_district'] ?? $district;

$preparer = $data['preparer'] ?? [];
$head = $data['head'] ?? [];

$candidates = $data['candidates'] ?? [];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Surat Pengantar ASTABRATA</title>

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
            margin-bottom: 24px;
        }

        .government {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .region {
            font-size: 11pt;
            text-transform: uppercase;
        }

        .address {
            font-size: 10pt;
        }

        .header-line {
            border: 0;
            border-top: 2px solid #000;
            margin-top: 12px;
        }

        .letter-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .letter-info td {
            padding: 2px 0;
            vertical-align: top;
        }

        .letter-info td:first-child {
            width: 20%;
        }

        .letter-info td:nth-child(2) {
            width: 4%;
        }

        .letter-body {
            text-align: justify;
            margin-top: 12px;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 55px;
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

        .section-title {
            text-align: center;
            font-size: 11pt;
            margin: 25px 0 12px;
        }

        .proposal-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }

        .proposal-table th,
        .proposal-table td {
            border: 1px solid #000;
            padding: 5px 3px;
            vertical-align: middle;
        }

        .proposal-table th {
            text-align: center;
            font-weight: bold;
        }

        .proposal-table .center {
            text-align: center;
        }

        .signature-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .signature-space {
            height: 65px;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="government">
            PEMERINTAH <?= $escape($government) ?>
        </div>

        <div class="region">
            KECAMATAN <?= $escape($data['creator']['region_name']) ?>
        </div>

        <div class="region">
            DESA/KELURAHAN <?= $escape($data['creator']['village_name']) ?>
        </div>

        <div class="address">
            Alamat <?= $escape($villageAddress) ?>
        </div>

        <hr class="header-line">
    </div>

    <table class="letter-info">
        <tr>
            <td>Nomor</td>
            <td>:</td>
            <td><?= $escape($letterNumber) ?></td>
        </tr>

        <tr>
            <td>Sifat</td>
            <td>:</td>
            <td>Biasa</td>
        </tr>

        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td><?= $escape($attachment) ?></td>
        </tr>

        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td>Usulan Calon KPM ASTABRATA</td>
        </tr>

        <tr>
            <td>Tujuan</td>
            <td>:</td>
            <td>
                Yth. Camat <?= $escape($data['creator']['region_name']) ?>
                di Tempat
            </td>
        </tr>

        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td><?= $escape($letterDate) ?></td>
        </tr>
    </table>

    <div class="letter-body">
        Bersama ini disampaikan calon KPM yang telah melalui
        pencarian dan identifikasi awal serta pelengkapan
        administrasi untuk dikonsolidasikan dan diteruskan
        sesuai mekanisme ASTABRATA.

        Daftar usulan dan dokumen pendukung terlampir.
    </div>

    <table class="signature-table">
        <tr>
            <td>
                Petugas Administrasi Desa/Kelurahan,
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
                    <?= $escape($data['creator']['name'] ?? '') ?>
                </div>

                <div class="signature-position">
                    <?= $escape($data['creator']['code'] ?? '') ?>
                </div>
            </td>

            <td>
                <div class="signature-name">
                    <?= $escape($data['creator']['leader_name'] ?? '') ?>
                </div>

                <div class="signature-position">
                    <?= $escape($data['creator']['leader_id'] ?? '') ?>
                </div>
            </td>
        </tr>
    </table>

    <h4 class="section-title">
        DAFTAR USULAN DESA/KELURAHAN
    </h4>

    <table class="proposal-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>No KK</th>
                <th>Desa/Kelurahan</th>
                <th>Hasil Identifikasi</th>
                <th>Kelengkapan</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach (($data['candidates'] ?? []) as $i => $candidate): ?>
                <tr>
                    <td class="center">
                        <?= $i + 1 ?>
                    </td>

                    <td>
                        <?= $escape($candidate['name'] ?? '') ?>
                    </td>

                    <td>
                        <?= $escape($candidate['nik'] ?? '') ?>
                    </td>

                    <td>
                        <?= $escape($candidate['no_kk'] ?? '') ?>
                    </td>

                    <td>
                        <?= $escape($candidate['village_name'] ?? '') ?>
                    </td>

                    <td>
                        Layak Diusulkan
                    </td>

                    <td>
                        <?= $escape($candidate['administrative_status'] ?? '') ?>
                    </td>

                    <td>
                        <?= $escape($candidate['notes'] ?? '') ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php for ($i = count($data['candidates'] ?? []); $i < 10; $i++): ?>
                <tr>
                    <?php for ($j = 0; $j < 8; $j++): ?>
                        <td>&nbsp;</td>
                    <?php endfor; ?>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <table class="signature-table">
        <tr>
            <td>Petugas Administrasi,</td>
            <td>Kepala Desa/Lurah,</td>
        </tr>

        <tr>
            <td class="signature-space"></td>
            <td class="signature-space"></td>
        </tr>

        <tr>
            <td>
                <strong>
                    <?= $escape($data['creator']['name'] ?? '') ?>
                </strong>
                <br>
                <?= $escape($data['creator']['code'] ?? '') ?>
            </td>

            <td>
                <strong>
                    <?= $escape($data['creator']['leader_name'] ?? '') ?>
                </strong>
                <br>
                <?= $escape($data['creator']['leader_id'] ?? '') ?>
            </td>
        </tr>
    </table>

</body>
</html>
