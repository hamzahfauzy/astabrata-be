
<?php
/**
 * AST-ADM-01-DE
 *
 * $formData:
 *   nomor_surat
 *   tanggal_surat
 *   kecamatan
 *   alamat_kecamatan
 *   officer.name
 *   officer.nip
 *   camat.name
 *   camat.nip
 *
 * $candidates:
 *   Daftar kandidat hasil konsolidasi submission desa/kelurahan.
 *
 * $meta:
 *   Metadata wilayah dan informasi dokumen.
 */

$formData  = $data ?? [];
$candidates = $data['candidates'] ?? [];
$meta      = $meta ?? [];

function adm01deEscape($value): string
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

function adm01deDate($value): string
{
    if (!$value) {
        return '-';
    }

    $timestamp = strtotime($value);

    return $timestamp
        ? date('d-m-Y', $timestamp)
        : adm01deEscape($value);
}
?>

<style>
    @page {
        size: A4 portrait;
        margin: 20mm 20mm 18mm;
    }

    .adm01de {
        font-family: "Times New Roman", serif;
        font-size: 12pt;
        line-height: 1.35;
        color: #000;
    }

    .adm01de table {
        width: 100%;
        border-collapse: collapse;
    }

    .adm01de .letter-header {
        text-align: center;
        border-bottom: 3px double #000;
        padding-bottom: 8px;
        margin-bottom: 15px;
    }

    .adm01de .letter-header h3,
    .adm01de .letter-header h4,
    .adm01de .letter-header p {
        margin: 0;
    }

    .adm01de .letter-header h3 {
        font-size: 14pt;
    }

    .adm01de .letter-header h4 {
        font-size: 13pt;
    }

    .adm01de .letter-title {
        text-align: center;
        margin: 20px 0;
    }

    .adm01de .letter-title h3 {
        font-size: 12pt;
        text-decoration: underline;
        margin: 0;
    }

    .adm01de .letter-meta td {
        padding: 2px 4px;
        vertical-align: top;
    }

    .adm01de .letter-body {
        text-align: justify;
        margin-top: 20px;
    }

    .adm01de .signature {
        width: 100%;
        margin-top: 30px;
        page-break-inside: avoid;
    }

    .adm01de .signature td {
        width: 50%;
        text-align: center;
        vertical-align: top;
    }

    .adm01de .signature-space {
        height: 75px;
    }

    .adm01de .name {
        font-weight: bold;
        text-decoration: underline;
    }

    .adm01de .page-break {
        page-break-before: always;
        break-before: page;
    }

    .adm01de .section-title {
        text-align: center;
        margin-bottom: 18px;
    }

    .adm01de .section-title h3 {
        font-size: 12pt;
        margin: 0;
        text-decoration: underline;
    }

    .adm01de .consolidation th,
    .adm01de .consolidation td {
        border: 1px solid #000;
        padding: 5px 4px;
        font-size: 10pt;
        vertical-align: middle;
    }

    .adm01de .consolidation th {
        text-align: center;
    }

    .adm01de .center {
        text-align: center;
    }

    .adm01de .status {
        text-align: center;
        white-space: nowrap;
    }

    .adm01de .footer-signature {
        margin-top: 25px;
        page-break-inside: avoid;
    }

    .adm01de .footer-signature td {
        width: 50%;
        text-align: center;
        vertical-align: top;
    }
</style>

<div class="adm01de">

    <!-- =================================================
         BAGIAN D
         SURAT PENGANTAR CAMAT
    ================================================== -->

    <div class="letter-header">
        <h3>PEMERINTAH KABUPATEN ASAHAN</h3>
        <h4>KECAMATAN <?= adm01deEscape($data['creator']['region_name'] ?? '') ?></h4>
        <p>
            Alamat: <?= adm01deEscape($meta['alamat_kecamatan'] ?? '') ?>
        </p>
    </div>

    <table class="letter-meta">
        <tr>
            <td width="17%">Nomor</td>
            <td width="3%">:</td>
            <td><?= adm01deEscape($formData['letter_number'] ?? '') ?></td>
        </tr>
        <tr>
            <td>Sifat</td>
            <td>:</td>
            <td>Biasa</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>Satu berkas</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td>Penyampaian Usulan Calon KPM ASTABRATA</td>
        </tr>
    </table>

    <p>
        Yth. Kepala Dinas Sosial Kabupaten Asahan<br>
        di -<br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kisaran
    </p>

    <p style="text-align:right">
        <?= adm01deEscape($meta['kecamatan'] ?? '') ?>,
        <?= adm01deDate($formData['tanggal_surat'] ?? '') ?>
    </p>

    <div class="letter-body">
        <p>
            Berdasarkan hasil konsolidasi dan pemeriksaan administratif
            tingkat kecamatan, bersama ini disampaikan daftar calon KPM
            ASTABRATA dari desa/kelurahan dalam wilayah Kecamatan
            <?= adm01deEscape($meta['kecamatan'] ?? '') ?>
            untuk dilakukan registrasi dan proses lebih lanjut sesuai ketentuan.
        </p>

        <p>
            Demikian disampaikan, atas perhatian dan kerja samanya
            diucapkan terima kasih.
        </p>
    </div>

    <table class="signature">
        <tr>
            <td>
                Petugas Pemeriksa Kecamatan
                <div class="signature-space"></div>
                <span class="name">
                    <?= adm01deEscape($formData['creator']['name'] ?? '') ?>
                </span>
                <br>
                NIP. <?= adm01deEscape($formData['creator']['code'] ?? '-') ?>
            </td>

            <td>
                Camat <?= adm01deEscape($formData['creator']['region_name'] ?? '') ?>
                <div class="signature-space"></div>
                <span class="name">
                    <?= adm01deEscape($formData['creator']['leader_name'] ?? '') ?>
                </span>
                <br>
                NIP. <?= adm01deEscape($formData['creator']['leader_id'] ?? '-') ?>
            </td>
        </tr>
    </table>


    <!-- =================================================
         BAGIAN E
         DAFTAR KONSOLIDASI KECAMATAN
    ================================================== -->

    <div class="page-break"></div>

    <div class="letter-header">
        <h3>PEMERINTAH KABUPATEN ASAHAN</h3>
        <h4>KECAMATAN <?= adm01deEscape($formData['creator']['region_name'] ?? '') ?></h4>
    </div>

    <div class="section-title">
        <h3>DAFTAR KONSOLIDASI KECAMATAN</h3>
    </div>

    <p>
        Kecamatan:
        <?= adm01deEscape($formData['creator']['region_name'] ?? '') ?>
    </p>

    <table class="consolidation">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="17%">Desa/Kel.</th>
                <th width="20%">Nama Calon KPM</th>
                <th width="17%">NIK</th>
                <th width="17%">No. KK</th>
                <th width="12%">Tanggal Usulan</th>
                <th width="12%">Status Administrasi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (empty($candidates)): ?>
                <tr>
                    <td colspan="7" class="center">
                        Belum terdapat data konsolidasi.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($candidates as $index => $candidate): ?>
                    <tr>
                        <td class="center">
                            <?= $index + 1 ?>
                        </td>
                        <td>
                            <?= adm01deEscape($candidate['village_name'] ?? '') ?>
                        </td>
                        <td>
                            <?= adm01deEscape($candidate['name'] ?? '') ?>
                        </td>
                        <td class="center">
                            <?= adm01deEscape($candidate['nik'] ?? '') ?>
                        </td>
                        <td class="center">
                            <?= adm01deEscape($candidate['no_kk'] ?? '') ?>
                        </td>
                        <td class="center">
                            <?= adm01deDate($candidate['proposal_date'] ?? '') ?>
                        </td>
                        <td class="status">
                            <?= adm01deEscape($candidate['administrative_status'] ?? '') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="footer-signature">
        <tr>
            <td></td>
            <td>
                <?= adm01deEscape($formData['creator']['region_name'] ?? '') ?>,
                <?= adm01deDate($formData['letter_date'] ?? '') ?>
                <br>
                Camat,
                <div class="signature-space"></div>
                <span class="name">
                    <?= adm01deEscape($formData['creator']['leader_name'] ?? '') ?>
                </span>
                <br>
                NIP. <?= adm01deEscape($formData['creator']['leader_id'] ?? '-') ?>
            </td>
        </tr>
    </table>

</div>
