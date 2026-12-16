<?php

namespace App\Modules\DataSource;

use PDO;
use RuntimeException;
use Throwable;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DataSourceProcessor
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function process(array $job): void
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM data_sources
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$job['data_source_id']]);

        $source = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$source) {
            throw new RuntimeException('Data source tidak ditemukan.');
        }

        if ($source['status'] !== 'ACTIVE') {
            throw new RuntimeException('Data source tidak aktif.');
        }

        // Bersihkan hasil percobaan sebelumnya.
        $delete = $this->db->prepare("
            DELETE FROM data_source_items
            WHERE data_source_run_id = ?
        ");

        $delete->execute([$job['id']]);

        // Ambil data dari sumber.
        if ($source['source_type'] === 'FILE') {
            $rows = $this->readFile($source);
        } elseif ($source['source_type'] === 'URL') {
            $rows = $this->fetchUrl($source);
        } else {
            throw new RuntimeException('Source type tidak dikenal.');
        }

        $this->saveRows($job['id'], $source, $rows);
    }

    /**
     * Membaca file CSV atau XLSX.
     */
    private function readFile(array $source): iterable
    {
        $path = $source['file_path'];

        if (!$path || !is_file($path)) {
            throw new RuntimeException('File sumber tidak ditemukan.');
        }

        $extension = strtolower(
            pathinfo($path, PATHINFO_EXTENSION)
        );

        if ($extension === 'csv') {
            $handle = fopen($path, 'r');

            if (!$handle) {
                throw new RuntimeException('Gagal membuka CSV.');
            }

            $headers = fgetcsv($handle);

            if (!$headers) {
                fclose($handle);
                throw new RuntimeException('Header CSV kosong.');
            }

            while (($values = fgetcsv($handle)) !== false) {
                yield array_combine(
                    $headers,
                    array_pad(
                        array_slice($values, 0, count($headers)),
                        count($headers),
                        null
                    )
                );
            }

            fclose($handle);
            return;
        }

        if (!in_array($extension, ['xlsx', 'xls'], true)) {
            throw new RuntimeException(
                'Format file tidak didukung.'
            );
        }

        $options = json_decode(
            $source['source_options'] ?? '{}',
            true
        ) ?: [];

        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);

        $spreadsheet = $reader->load($path);

        $sheetName = $options['sheet'] ?? null;

        $sheet = $sheetName
            ? $spreadsheet->getSheetByName($sheetName)
            : $spreadsheet->getActiveSheet();

        if (!$sheet) {
            throw new RuntimeException('Sheet Excel tidak ditemukan.');
        }

        $headerRow = (int) ($options['header_row'] ?? 1);
        $startRow = (int) ($options['start_row'] ?? $headerRow + 1);

        $headers = $sheet->rangeToArray(
            'A' . $headerRow . ':' .
            $sheet->getHighestColumn() . $headerRow,
            null,
            true,
            false
        )[0];

        foreach ($sheet->getRowIterator($startRow) as $row) {
            $values = [];

            foreach ($sheet->getColumnIterator() as $column) {
                $cell = $sheet->getCell(
                    $column->getColumnIndex() . $row->getRowIndex()
                );

                $values[] = $cell->getValue();
            }

            $values = array_slice($values, 0, count($headers));

            if (count(array_filter($values, fn($v) => $v !== null && $v !== '')) === 0) {
                continue;
            }

            yield array_combine($headers, $values);
        }

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);
    }

    /**
     * Mengambil data dari endpoint URL.
     */
    private function fetchUrl(array $source): iterable
    {
        $options = json_decode(
            $source['source_options'] ?? '{}',
            true
        ) ?: [];

        $credentials = json_decode(
            $source['source_credentials'] ?? '{}',
            true
        ) ?: [];

        $method = strtoupper($options['method'] ?? 'GET');

        if (!in_array($method, ['GET', 'POST'], true)) {
            throw new RuntimeException('HTTP method tidak didukung.');
        }

        $headers = $options['headers'] ?? [
            'Accept' => 'application/json'
        ];

        $headerLines = [];

        foreach ($headers as $key => $value) {
            $headerLines[] = $key . ': ' . $value;
        }

        if (($credentials['type'] ?? '') === 'BEARER') {
            $token = $credentials['token'] ?? '';

            if (!$token) {
                throw new RuntimeException('Bearer token kosong.');
            }

            $headerLines[] = 'Authorization: Bearer ' . $token;
        }

        $ch = curl_init($source['source_url']);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headerLines,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        if ($response === false || $curlError) {
            throw new RuntimeException(
                'HTTP request gagal: ' . $curlError
            );
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            throw new RuntimeException(
                'Endpoint mengembalikan HTTP ' . $httpCode
            );
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Response bukan JSON valid.');
        }

        $path = $options['response_data_path'] ?? '';

        if ($path !== '') {
            foreach (explode('.', $path) as $segment) {
                if (!is_array($data) || !array_key_exists($segment, $data)) {
                    throw new RuntimeException(
                        'Response data path tidak ditemukan: ' . $path
                    );
                }

                $data = $data[$segment];
            }
        }

        if (!is_array($data)) {
            throw new RuntimeException('Format data response tidak valid.');
        }

        if ($data !== [] && !array_is_list($data)) {
            throw new RuntimeException(
                'Data response harus berupa array/list record.'
            );
        }

        foreach ($data as $row) {
            if (!is_array($row)) {
                throw new RuntimeException(
                    'Format record API tidak valid.'
                );
            }

            yield $row;
        }
    }

    /**
     * Mengambil nilai berdasarkan mapping.
     * Mendukung key bertingkat dengan tanda titik.
     */
    private function getValue(array $row, string $key): mixed
    {
        $value = $row;

        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return null;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * Normalisasi dan simpan data per 500 record.
     */
    private function saveRows(
        int $runId,
        array $source,
        iterable $rows
    ): void {
        $total = 0;
        $success = 0;
        $failed = 0;

        $batch = [];
        $errors = [];

        foreach ($rows as $row) {
            $total++;

            try {
                $nik = trim((string) $this->getValue(
                    $row,
                    $source['nik_key']
                ));

                $noKK = trim((string) $this->getValue(
                    $row,
                    $source['no_kk_key']
                ));

                $name = trim((string) $this->getValue(
                    $row,
                    $source['name_key']
                ));

                $region = trim((string) $this->getValue(
                    $row,
                    $source['region_key']
                ));

                $village = trim((string) $this->getValue(
                    $row,
                    $source['village_key']
                ));
                
                $address = trim((string) $this->getValue(
                    $row,
                    $source['address_key']
                ));

                if (
                    $nik === '' ||
                    $noKK === '' ||
                    $name === '' ||
                    $region === '' ||
                    $village === '' ||
                    $address === ''
                ) {
                    throw new RuntimeException(
                        'Field wajib kosong.'
                    );
                }

                $batch[] = [
                    $nik,
                    $noKK,
                    $name,
                    $region,
                    $village,
                    $address,
                    json_encode(
                        $row,
                        JSON_UNESCAPED_UNICODE |
                        JSON_INVALID_UTF8_SUBSTITUTE
                    )
                ];

                $success++;

            } catch (Throwable $e) {
                $failed++;

                if (count($errors) < 20) {
                    $errors[] = "Row {$total}: " . $e->getMessage();
                }
            }

            if (count($batch) >= 500) {
                $this->insertBatch($runId, $batch);
                $batch = [];
            }
        }

        if ($batch) {
            $this->insertBatch($runId, $batch);
        }

        $stmt = $this->db->prepare("
            UPDATE data_source_runs
            SET
                total_records = ?,
                success_records = ?,
                failed_records = ?,
                error_message = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $total,
            $success,
            $failed,
            $errors
                ? implode("\n", $errors)
                : null,
            $runId
        ]);

        if ($total === 0) {
            throw new RuntimeException('Tidak ada data yang ditemukan.');
        }
    }

    private function insertBatch(int $runId, array $batch): void
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("
                INSERT INTO data_source_items (
                    data_source_run_id,
                    nik,
                    no_kk,
                    name,
                    region_code,
                    village_code,
                    address,
                    metadata
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            foreach ($batch as $row) {
                $stmt->execute([
                    $runId,
                    ...$row
                ]);
            }

            $this->db->commit();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
