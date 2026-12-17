
<?php
/**
 * Template Printout AST-ADM-01-F
 *
 * Variabel:
 * $candidate : data kandidat dari tabel candidates
 * $formData  : data form_data hasil submission
 * $meta      : metadata submission (opsional)
 */

$candidate = $data['candidate'] ?? [];
$formData  = $data ?? [];
$meta      = $meta ?? [];

function adm01fEscape($value): string
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

function adm01fChecked($document, $key): string
{
    return !empty($document[$key]) ? '&#10003;' : '';
}

function adm01fValue($data, $key): string
{
    return adm01fEscape($data->{$key} ?? '-');
}

$documents = [
    'surat_pengantar_desa' => 'Surat Pengantar Desa/Kelurahan',
    'daftar_usulan_desa'   => 'Daftar Usulan Desa/Kelurahan',
    'surat_keterangan_kades' => 'Surat Keterangan Kepala Desa/Lurah',
    'ast_idi_01'           => 'Instrumen AST-IDI-01',
    'ast_ksd_01'           => 'Surat Pernyataan Kesediaan AST-KSD-01',
    'ast_ppse_01'          => 'Profil KPM AST-PPSE-01',
    'ktp_kk'               => 'Salinan KTP dan Kartu Keluarga',
    'bukti_pendukung'      => 'Bukti Pendukung Lain yang Relevan',
];

$result = $formData['result'] ?? '';
$correction = $formData['correction'] ?? '';
?>

<style>
    @page {
        size: A4 portrait;
        margin: 15mm 17mm;
    }

    .adm01f {
        font-family: "Times New Roman", serif;
        font-size: 11pt;
        color: #000;
        line-height: 1.35;
    }

    .adm01f table {
        width: 100%;
        border-collapse: collapse;
    }

    .adm01f .header {
        text-align: center;
        border-bottom: 3px double #000;
        padding-bottom: 8px;
        margin-bottom: 15px;
    }

    .adm01f .header h3,
    .adm01f .header h4,
    .adm01f .header p {
        margin: 0;
    }

    .adm01f .header h3 {
        font-size: 13pt;
        text-transform: uppercase;
    }

    .adm01f .header h4 {
        font-size: 12pt;
        text-transform: uppercase;
    }

    .adm01f .title {
        text-align: center;
        margin: 18px 0;
    }

    .adm01f .title h3 {
        font-size: 12pt;
        text-decoration: underline;
        margin: 0;
    }

    .adm01f .title p {
        margin: 3px 0 0;
    }

    .adm01f .identity td {
        padding: 3px 5px;
        vertical-align: top;
    }

    .adm01f .checklist {
        margin-top: 12px;
    }

    .adm01f .checklist th,
    .adm01f .checklist td {
        border: 1px solid #000;
        padding: 6px 5px;
        vertical-align: middle;
    }

    .adm01f .checklist th {
        text-align: center;
        font-weight: bold;
    }

    .adm01f .center {
        text-align: center;
    }

    .adm01f .section-title {
        font-weight: bold;
        margin: 16px 0 6px;
    }

    .adm01f .result-box {
        border: 1px solid #000;
        padding: 9px;
        margin-top: 7px;
    }

    .adm01f .correction {
        border: 1px solid #000;
        min-height: 65px;
        padding: 7px;
        margin-top: 5px;
        white-space: pre-wrap;
    }

    .adm01f .signatures {
        margin-top: 25px;
        page-break-inside: avoid;
    }

    .adm01f .signatures td {
        width: 50%;
        text-align: center;
        vertical-align: top;
        padding: 5px;
    }

    .adm01f .signature-space {
        height: 65px;
    }

    .adm01f .name {
        font-weight: bold;
        text-decoration: underline;
    }
</style>

<div class="adm01f">

    <!-- KOP SURAT -->
    <div class="header">
        <h3>PEMERINTAH KABUPATEN ASAHAN</h3>
        <h4>KECAMATAN <?= adm01fEscape($formData['creator']->region_name ?? '') ?></h4>
        <p>Alamat: <?= adm01fEscape($meta['alamat_kecamatan'] ?? '') ?></p>
    </div>

    <!-- JUDUL -->
    <div class="title">
        <h3>CEKLIS ADMINISTRATIF KECAMATAN</h3>
        <p>AST-ADM-01-F</p>
    </div>

    <!-- IDENTITAS CALON KPM -->
    <p class="section-title">A. IDENTITAS CALON KPM</p>

    <table class="identity">
        <tr>
            <td width="27%">Nama Calon KPM</td>
            <td width="3%">:</td>
            <td><?= adm01fValue($candidate, 'name') ?></td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td><?= adm01fValue($candidate, 'nik') ?></td>
        </tr>
        <tr>
            <td>Nomor KK</td>
            <td>:</td>
            <td><?= adm01fValue($candidate, 'no_kk') ?></td>
        </tr>
        <tr>
            <td>Desa/Kelurahan</td>
            <td>:</td>
            <td><?= adm01fValue($candidate, 'village_name') ?></td>
        </tr>
        <tr>
            <td>Kecamatan</td>
            <td>:</td>
            <td><?= adm01fValue($candidate, 'region_name') ?></td>
        </tr>
        <tr>
            <td>Tanggal Pemeriksaan</td>
            <td>:</td>
            <td><?= $formData['created_at'] ?></td>
        </tr>
    </table>

    <!-- CEKLIS ADMINISTRATIF -->
    <p class="section-title">B. CEKLIS KELENGKAPAN ADMINISTRASI</p>

    <table class="checklist">
        <thead>
            <tr>
                <th width="6%">No.</th>
                <th width="34%">Dokumen</th>
                <th width="13%">Ada</th>
                <th width="22%">Sah/Terbaca</th>
                <th width="25%">Sesuai Identitas</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($documents as $key => $label): ?>
                <?php
                    $value = $formData[$key] ?? [];
                    if (!is_array($value)) {
                        $value = [];
                    }
                ?>
                <tr>
                    <td class="center"><?= $no++ ?></td>
                    <td><?= adm01fEscape($label) ?></td>
                    <td class="center">
                        <?= in_array('Ada', $value, true) ? 'v' : '' ?>
                    </td>
                    <td class="center">
                        <?= in_array('Sah/Terbaca', $value, true) ? 'v' : '' ?>
                    </td>
                    <td class="center">
                        <?= in_array('Sesuai Identitas', $value, true) ? 'v' : '' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- HASIL PEMERIKSAAN -->
    <p class="section-title">C. HASIL PEMERIKSAAN ADMINISTRATIF</p>

    <div class="result-box">
        <p>
            <?= $result === 'Lengkap dan Diteruskan' ? 'v' : 'x' ?>
            Lengkap dan Diteruskan
        </p>
        <p>
            <?= $result === 'Dikembalikan untuk Perbaikan' ? 'v' : 'x' ?>
            Dikembalikan untuk Perbaikan
        </p>
    </div>

    <!-- CATATAN PERBAIKAN -->
    <p class="section-title">
        D. DAFTAR KEKURANGAN, PENANGGUNG JAWAB, DAN TENGGAT
    </p>

    <div class="correction">
        <?= adm01fEscape($correction ?: '-') ?>
    </div>

    <!-- PENGESAHAN -->
    <table class="signatures">
        <tr>
            <td>
                Petugas Pemeriksa Kecamatan
                <div class="signature-space"></div>
                <span class="name">
                    <?= adm01fEscape($formData['creator']->name ?? '') ?>
                </span>
                <br>
                NIP. <?= adm01fEscape($formData['creator']->code ?? '-') ?>
            </td>
            <td>
                Camat atau Pejabat yang Ditugaskan
                <div class="signature-space"></div>
                <span class="name">
                    <?= adm01fEscape($formData['creator']->leader_name ?? '') ?>
                </span>
                <br>
                NIP. <?= adm01fEscape($formData['creator']->leader_id ?? '-') ?>
            </td>
        </tr>
    </table>

</div>
