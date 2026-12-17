
<?php

/**
 * Template Print AST-PPSE-01
 * Input: $data = decoded form_data
 */

$form = is_array($data ?? null) ? $data : [];

$profile     = $form['profile'] ?? [];
$periods     = $form['periods'] ?? [];
$business    = $form['business'] ?? [];
$assessments = $form['assessments'] ?? [];
$purposes    = $form['purposes'] ?? [];
$budgets     = $form['budgets'] ?? [];
$income      = $form['income'] ?? [];
$documents   = $form['documents'] ?? [];

/**
 * Helper nilai.
 */
$val = function ($value, $fallback = '-') {
    if ($value === null || $value === '' || $value === 'Choose') {
        return $fallback;
    }

    if (is_array($value)) {
        return $fallback;
    }

    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$money = function ($value) {
    if ($value === null || $value === '') {
        return 0;
    }

    // Mendukung format Indonesia: 1.234.567
    $number = preg_replace('/[^0-9]/', '', (string) $value);

    return (float) $number;
};

$formatMoney = function ($value) {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};

$formatDate = function ($value = null) {
    if (!$value) {
        return '-';
    }

    $timestamp = strtotime($value);

    return $timestamp
        ? date('d-m-Y', $timestamp)
        : '-';
};

/**
 * Format lokasi usaha.
 */
$businessLocation = '-';

if (($business['is_location_in_home'] ?? '') === 'Ya') {
    $businessLocation = 'Di rumah';
} elseif (($business['is_location_in_home'] ?? '') === 'Tidak') {
    $businessLocation = 'Di luar rumah';
}

$businessAddress = array_filter([
    $business['address'] ?? '',
    $business['village'] ?? '',
    $business['region'] ?? '',
    $business['regency'] ?? '',
    $business['province'] ?? ''
]);

if ($businessAddress) {
    $businessLocation .= ' - ' . implode(', ', $businessAddress);
}

/**
 * RAB.
 */
$budgetDescriptions = $budgets['description'] ?? [];
$budgetQty          = $budgets['qty'] ?? [];
$budgetUnit         = $budgets['unit'] ?? [];
$budgetPrice        = $budgets['price'] ?? [];

$budgetRows = [];
$budgetTotal = 0;

$countBudget = max(
    count($budgetDescriptions),
    count($budgetQty),
    count($budgetUnit),
    count($budgetPrice)
);

for ($i = 0; $i < $countBudget; $i++) {
    $qty = $money($budgetQty[$i] ?? 0);
    $price = $money($budgetPrice[$i] ?? 0);
    $total = $qty * $price;

    $budgetTotal += $total;

    $budgetRows[] = [
        'description' => $budgetDescriptions[$i] ?? '',
        'qty' => $budgetQty[$i] ?? '',
        'unit' => $budgetUnit[$i] ?? '',
        'price' => $budgetPrice[$i] ?? '',
        'total' => $total
    ];
}

/**
 * Pendapatan keluarga.
 */
$incomeDescriptions = $income['description'] ?? [];
$incomeAmounts      = $income['amount'] ?? [];

$incomeRows = [];
$incomeTotal = 0;

$countIncome = max(
    count($incomeDescriptions),
    count($incomeAmounts)
);

for ($i = 0; $i < $countIncome; $i++) {
    $amount = $money($incomeAmounts[$i] ?? 0);

    $incomeTotal += $amount;

    $incomeRows[] = [
        'description' => $incomeDescriptions[$i] ?? '',
        'amount' => $amount
    ];
}

/**
 * Dokumen pendukung.
 */
$documentLabels = [
    'identity_card' => 'KTP',
    'family_card' => 'Kartu Keluarga',
    'home_image' => 'Rumah atau Tempat Tinggal'
];

?>

<style>
    @page {
        size: A4 portrait;
        margin: 18mm 15mm 18mm 15mm;
    }

    body {
        font-family: "DejaVu Sans", sans-serif;
        font-size: 10px;
        color: #222;
        line-height: 1.4;
    }

    .document-title {
        text-align: center;
        margin-bottom: 18px;
    }

    .document-title h2 {
        font-size: 14px;
        margin: 0 0 4px;
        font-weight: bold;
    }

    .document-title h3 {
        font-size: 12px;
        margin: 0;
        font-weight: bold;
    }

    .section-title {
        font-size: 11px;
        font-weight: bold;
        margin: 15px 0 7px;
        padding: 5px 7px;
        background: #e8eff5;
        border-left: 3px solid #17365d;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    th, td {
        border: 1px solid #bfc7ce;
        padding: 5px 6px;
        vertical-align: top;
    }

    th {
        background: #17365d;
        color: #fff;
        font-weight: bold;
        text-align: center;
    }

    .label {
        width: 30%;
        background: #e8eff5;
        font-weight: bold;
    }

    .value {
        width: 70%;
    }

    .text-area {
        min-height: 45px;
        white-space: pre-wrap;
    }

    .empty {
        color: #777;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .no-border td {
        border: none;
    }

    .signature-table {
        margin-top: 35px;
    }

    .signature-space {
        height: 65px;
    }

    .document-box {
        margin-bottom: 12px;
        page-break-inside: avoid;
    }

    .document-preview {
        height: 100px;
        text-align: center;
        vertical-align: middle;
        background: #f8f9fa;
        color: #666;
    }

    .document-info {
        line-height: 1.7;
    }

    .small {
        font-size: 9px;
    }

    .total-row {
        font-weight: bold;
        background: #e8eff5;
    }

    .page-break {
        page-break-before: always;
    }

    tr {
        page-break-inside: avoid;
    }
</style>

<!-- JUDUL -->
<div class="document-title">
    <h2>INSTRUMEN V</h2>
    <h3>PROFIL PENERIMA MANFAAT PPSE</h3>
    <p>
        <strong>Kode Instrumen: AST-PPSE-01</strong>
    </p>
</div>

<!-- A. DATA UMUM -->
<div class="section-title">A. DATA UMUM</div>

<table>
    <tr>
        <td class="label">Jenis Program</td>
        <td class="value"><?= $val($periods['program_type'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Nama</td>
        <td><?= $val($profile['name'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">NIK</td>
        <td><?= $val($profile['nik'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Nomor KK</td>
        <td><?= $val($profile['no_kk'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Nomor HP WA</td>
        <td><?= $val($periods['phone'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Alamat KTP</td>
        <td><?= $val($periods['address'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Desa/Kelurahan</td>
        <td><?= $val($periods['village'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Kecamatan</td>
        <td><?= $val($periods['region'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Pendidikan</td>
        <td><?= $val($periods['education'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Jumlah Tanggungan</td>
        <td><?= $val($periods['family_dependent_number'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Bansos yang Diterima</td>
        <td><?= $val($periods['social_assistance_type'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Bantuan Usaha yang Pernah atau Sedang Diterima</td>
        <td><?= $val($periods['business_assistance_type'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Rekening Bank Non Bansos</td>
        <td>
            <?php if (($periods['has_bank_account'] ?? '') === 'Ya'): ?>
                <?= $val($periods['bank_name'] ?? null) ?><br>
                Atas Nama: <?= $val($periods['bank_account_name'] ?? null) ?><br>
                Nomor Rekening: <?= $val($periods['bank_account_number'] ?? null) ?>
            <?php else: ?>
                Tidak memiliki rekening bank
            <?php endif; ?>
        </td>
    </tr>
</table>

<!-- B. PROFIL USAHA -->
<div class="section-title">B. PROFIL USAHA DAN POTENSI</div>

<table>
    <tr>
        <td class="label">Usaha yang Berjalan</td>
        <td><?= $val($business['is_active'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Klaster Usaha</td>
        <td><?= $val($business['cluster'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Produk Usaha</td>
        <td><?= $val($business['product'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Pengelola Usaha</td>
        <td><?= $val($business['manager'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Lokasi Usaha</td>
        <td><?= $val($businessLocation) ?></td>
    </tr>
    <tr>
        <td class="label">Bulan Tahun Mulai</td>
        <td><?= $val($business['start_month'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Luas Tanah</td>
        <td><?= $val($business['surface_area'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Luas Bangunan</td>
        <td><?= $val($business['building_area'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Daya Listrik</td>
        <td><?= $val($business['electricity'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Jumlah Pekerja</td>
        <td>
            <?php if (($business['has_employee'] ?? '') === 'Ya'): ?>
                <?= $val($business['num_of_employee'] ?? null) ?> orang
            <?php elseif (($business['has_employee'] ?? '') === 'Tidak'): ?>
                Tidak memiliki pekerja
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
    </tr>
    <tr>
        <td class="label">Kemampuan Produksi</td>
        <td><?= $val($business['daily_production'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Izin atau Sertifikat</td>
        <td><?= $val($business['legal'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Keterampilan dan Pengalaman</td>
        <td class="empty">............................................................</td>
    </tr>
    <tr>
        <td class="label">Aset Produktif</td>
        <td class="empty">............................................................</td>
    </tr>
</table>

<!-- C. PERMASALAHAN -->
<div class="section-title">C. PERMASALAHAN, TUJUAN DAN KEBUTUHAN</div>

<table>
    <tr>
        <td colspan="2" class="label">Permasalahan Utama</td>
    </tr>
    <tr>
        <td colspan="2" class="text-area">
            <?= $val($purposes['issue'] ?? null) ?>
        </td>
    </tr>

    <tr>
        <td colspan="2" class="label">Tujuan yang Ingin Dicapai</td>
    </tr>
    <tr>
        <td colspan="2" class="text-area">
            <?= $val($purposes['goals'] ?? null) ?>
        </td>
    </tr>

    <tr>
        <td colspan="2" class="label">Kebutuhan Intervensi atau Rujukan</td>
    </tr>
    <tr>
        <td colspan="2" class="text-area">
            <span class="empty">Belum dicatat dalam data instrumen.</span>
        </td>
    </tr>

    <tr>
        <td colspan="2" class="label">Kebutuhan Pelatihan</td>
    </tr>
    <tr>
        <td colspan="2" class="text-area">
            <?= $val($purposes['training_needs'] ?? null) ?>
        </td>
    </tr>
</table>

<!-- D. RAB -->
<div class="section-title">D. RENCANA ANGGARAN KEBUTUHAN APABILA RELEVAN</div>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="28%">Uraian</th>
            <th width="10%">Jumlah</th>
            <th width="10%">Satuan</th>
            <th width="17%">Harga Satuan</th>
            <th width="17%">Total</th>
            <th width="13%">Prioritas</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($budgetRows): ?>
            <?php foreach ($budgetRows as $i => $row): ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td><?= $val($row['description']) ?></td>
                    <td class="text-center"><?= $val($row['qty']) ?></td>
                    <td class="text-center"><?= $val($row['unit']) ?></td>
                    <td class="text-right">
                        <?= $formatMoney($money($row['price'])) ?>
                    </td>
                    <td class="text-right">
                        <?= $formatMoney($row['total']) ?>
                    </td>
                    <td class="text-center">-</td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">Tidak ada rencana anggaran.</td>
            </tr>
        <?php endif; ?>

        <tr class="total-row">
            <td colspan="5" class="text-right">TOTAL</td>
            <td class="text-right"><?= $formatMoney($budgetTotal) ?></td>
            <td></td>
        </tr>
    </tbody>
</table>

<!-- E. PENDAPATAN -->
<div class="section-title">E. PENDAPATAN DAN VERIFIKASI</div>

<table>
    <tr>
        <td class="label">Omzet per Bulan atau Siklus</td>
        <td class="empty">............................................................</td>
    </tr>
    <tr>
        <td class="label">Biaya Usaha HPP</td>
        <td class="empty">............................................................</td>
    </tr>
    <tr>
        <td class="label">Penghasilan Bersih Usaha</td>
        <td class="empty">............................................................</td>
    </tr>
    <tr>
        <td class="label">Pendapatan Keluarga di Luar Usaha</td>
        <td>
            <?= $formatMoney($incomeTotal) ?>
        </td>
    </tr>
    <tr>
        <td class="label">Keterangan Perhitungan</td>
        <td>
            <?php if ($incomeRows): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Jenis Penghasilan</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($incomeRows as $row): ?>
                            <tr>
                                <td><?= $val($row['description']) ?></td>
                                <td class="text-right">
                                    <?= $formatMoney($row['amount']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
    </tr>
    <tr>
        <td class="label">Nama Petugas</td>
        <td><?= $val($assessments['assessment_person'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Unsur Pendamping</td>
        <td class="empty">............................................................</td>
    </tr>
    <tr>
        <td class="label">Nomor HP</td>
        <td><?= $val($periods['phone'] ?? null) ?></td>
    </tr>
    <tr>
        <td class="label">Tanggal Verifikasi</td>
        <td class="empty">............................................................</td>
    </tr>
    <tr>
        <td class="label">Hasil Verifikasi</td>
        <td class="empty">............................................................</td>
    </tr>
</table>

<!-- F. DOKUMENTASI -->
<div class="page-break"></div>

<div class="section-title">F. DOKUMENTASI DAN VERIFIKASI LAPANGAN</div>

<?php foreach ($documentLabels as $key => $label): ?>
    <?php
        $document = $documents[$key] ?? null;
        $documentName = $document['original_name'] ?? null;
    ?>

    <div class="document-box">
        <table>
            <thead>
                <tr>
                    <th width="50%"><?= $label ?></th>
                    <th width="50%">Identitas Dokumentasi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="document-preview">
                        <?php if ($document): ?>
                            <strong>DOKUMEN TERLAMPIR</strong><br>
                            <span class="small">
                                <?= $val($documentName) ?>
                            </span>
                        <?php else: ?>
                            RUANG FOTO / DOKUMEN
                        <?php endif; ?>
                    </td>
                    <td class="document-info">
                        Nama berkas: <?= $val($documentName) ?><br>
                        Tanggal: ........................................<br>
                        Lokasi/geotag:
                        <?= $val($assessments['geo_tag'] ?? null) ?><br>
                        Sumber: ........................................<br>
                        Diverifikasi oleh: ........................................
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
<?php endforeach; ?>

<table>
    <tr>
        <th>Catatan Verifikasi dan Ketidaksesuaian</th>
    </tr>
    <tr>
        <td class="text-area">
            <br><br>
        </td>
    </tr>
    <tr>
        <th>Tindakan Korektif atau Dokumen yang Harus Dilengkapi</th>
    </tr>
    <tr>
        <td class="text-area">
            <br><br>
        </td>
    </tr>
</table>

<!-- TANDA TANGAN -->
<table class="signature-table no-border">
    <tr>
        <td width="50%" class="text-center">
            Petugas Verifikasi,
        </td>
        <td width="50%" class="text-center">
            KPM,
        </td>
    </tr>
    <tr>
        <td class="signature-space"></td>
        <td class="signature-space"></td>
    </tr>
    <tr>
        <td class="text-center">
            <?= $val($data['creator']->name ?? '') ?><br>
            <?= $val($data['creator']->code ?? '') ?>
        </td>
        <td class="text-center">
            <?= $val($data['creator']->leader_name ?? '') ?><br>
            <?= $val($data['creator']->leader_id ?? '') ?>
        </td>
    </tr>
</table>
