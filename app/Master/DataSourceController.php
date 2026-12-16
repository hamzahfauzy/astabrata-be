<?php

namespace App\Master;

use finfo;
use InvalidArgumentException;
use JsonException;
use Libraries\Database;
use Libraries\Request;
use Libraries\Response;
use PDO;
use RuntimeException;
use Throwable;

class DataSourceController
{
    private PDO $db;

    private string $storagePath;

    public function __construct()
    {
        $this->db = Database::getConnection();

        // Simpan file di luar public directory.
        $this->storagePath = dirname(__DIR__, 2) . '/storage/data-sources';
    }

    /**
     * Create Data Source
     *
     * Request:
     * - multipart/form-data untuk FILE
     * - application/json untuk URL
     */
    public function create()
    {
        $storedFile = null;

        try {
            $input = $_POST;

            // Mendukung JSON request untuk source URL.
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

            if (str_contains($contentType, 'application/json')) {
                $input = json_decode(
                    file_get_contents('php://input'),
                    true
                );

                if (!is_array($input)) {
                    throw new InvalidArgumentException(
                        'Format JSON tidak valid.'
                    );
                }
            }

            // 1. Validasi field umum.
            $name = trim($input['name'] ?? '');
            $versionCode = trim($input['version_code'] ?? '');
            $sourceType = strtoupper(
                trim($input['source_type'] ?? '')
            );

            if ($name === '') {
                throw new InvalidArgumentException(
                    'Nama data source wajib diisi.'
                );
            }

            if ($versionCode === '') {
                throw new InvalidArgumentException(
                    'Version code wajib diisi.'
                );
            }

            if (!in_array($sourceType, ['FILE', 'URL'], true)) {
                throw new InvalidArgumentException(
                    'Source type harus FILE atau URL.'
                );
            }

            // 2. Validasi field mapping.
            $mappingFields = [
                'nik_key',
                'no_kk_key',
                'name_key',
                'region_key',
                'village_key',
                'address_key',
            ];

            $mapping = [];

            foreach ($mappingFields as $field) {
                $value = trim($input[$field] ?? '');

                if ($value === '') {
                    throw new InvalidArgumentException(
                        "{$field} wajib diisi."
                    );
                }

                if (strlen($value) > 255) {
                    throw new InvalidArgumentException(
                        "{$field} maksimal 255 karakter."
                    );
                }

                $mapping[$field] = $value;
            }

            // 3. Konfigurasi tambahan.
            $credentials = $this->parseJson(
                $input['source_credentials'] ?? null,
                'Source credentials'
            );

            $options = $this->parseJson(
                $input['source_options'] ?? null,
                'Source options'
            );

            $fileName = null;
            $filePath = null;
            $sourceUrl = null;

            // 4. Proses berdasarkan source type.
            if ($sourceType === 'FILE') {
                $file = $_FILES['file'] ?? null;

                if (!$file) {
                    throw new InvalidArgumentException(
                        'File sumber wajib diunggah.'
                    );
                }

                [$fileName, $filePath] = $this->uploadFile($file);

                $storedFile = $filePath;

                $credentials = null;
                $sourceUrl = null;
            }

            if ($sourceType === 'URL') {
                $sourceUrl = trim(
                    $input['source_url'] ?? ''
                );

                if (
                    $sourceUrl === '' ||
                    !filter_var($sourceUrl, FILTER_VALIDATE_URL)
                ) {
                    throw new InvalidArgumentException(
                        'Source URL tidak valid.'
                    );
                }

                $scheme = strtolower(
                    parse_url($sourceUrl, PHP_URL_SCHEME) ?? ''
                );

                if (!in_array($scheme, ['http', 'https'], true)) {
                    throw new InvalidArgumentException(
                        'Source URL harus menggunakan HTTP atau HTTPS.'
                    );
                }
            }

            // 5. Status awal.
            $status = strtoupper(
                trim($input['status'] ?? 'INACTIVE')
            );

            if (!in_array($status, ['ACTIVE', 'INACTIVE'], true)) {
                throw new InvalidArgumentException(
                    'Status harus ACTIVE atau INACTIVE.'
                );
            }

            // 6. Insert database.
            $sql = "
                INSERT INTO data_sources (
                    name,
                    version_code,
                    source_type,
                    file_name,
                    file_path,
                    source_url,
                    source_credentials,
                    nik_key,
                    no_kk_key,
                    name_key,
                    region_key,
                    village_key,
                    address_key,
                    source_options,
                    status
                ) VALUES (
                    :name,
                    :version_code,
                    :source_type,
                    :file_name,
                    :file_path,
                    :source_url,
                    :source_credentials,
                    :nik_key,
                    :no_kk_key,
                    :name_key,
                    :region_key,
                    :village_key,
                    :address_key,
                    :source_options,
                    :status
                )
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':name' => $name,
                ':version_code' => $versionCode,
                ':source_type' => $sourceType,
                ':file_name' => $fileName,
                ':file_path' => $filePath,
                ':source_url' => $sourceUrl,

                ':source_credentials' => $credentials !== null
                    ? json_encode($credentials, JSON_THROW_ON_ERROR)
                    : null,

                ':nik_key' => $mapping['nik_key'],
                ':no_kk_key' => $mapping['no_kk_key'],
                ':name_key' => $mapping['name_key'],
                ':region_key' => $mapping['region_key'],
                ':village_key' => $mapping['village_key'],
                ':address_key' => $mapping['address_key'],

                ':source_options' => $options !== null
                    ? json_encode($options, JSON_THROW_ON_ERROR)
                    : null,

                ':status' => $status
            ]);

            $id = (int) $this->db->lastInsertId();

            return Response::json(
                'Data source berhasil dibuat.',
                [
                    'id' => $id,
                    'name' => $name,
                    'version_code' => $versionCode,
                    'source_type' => $sourceType,
                    'status' => $status
                ]
            );

        } catch (InvalidArgumentException $e) {

            return Response::json(
                $e->getMessage(),
                [],
                422
            );

        } catch (Throwable $e) {

            // Hapus file jika database gagal menyimpan.
            if ($storedFile && is_file($storedFile)) {
                @unlink($storedFile);
            }

            error_log(
                '[DataSourceController::create] ' .
                $e->getMessage()
            );

            return Response::json(
                'Gagal membuat data source. '. $e->getMessage(),
                [],
                500
            );
        }
    }

    public function update(Request $request)
    {
        $storedFile = null;
        $oldFilePath = null;
        $id = $request->params('id');

        try {
            $id = (int) $id;

            if ($id <= 0) {
                throw new InvalidArgumentException(
                    'ID data source tidak valid.'
                );
            }

            // 1. Ambil data lama.
            $stmt = $this->db->prepare("
                SELECT *
                FROM data_sources
                WHERE id = :id
                LIMIT 1
            ");

            $stmt->execute([':id' => $id]);

            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$existing) {
                return Response::json(
                    'Data source tidak ditemukan.',
                    [],
                    404
                );
            }

            $oldFilePath = $existing['file_path'];

            // 2. Ambil input.
            $input = $_POST;

            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

            if (str_contains($contentType, 'application/json')) {
                $input = json_decode(
                    file_get_contents('php://input'),
                    true
                );

                if (!is_array($input)) {
                    throw new InvalidArgumentException(
                        'Format JSON tidak valid.'
                    );
                }
            }

            // 3. Field umum.
            $name = trim(
                $input['name'] ?? $existing['name']
            );

            $versionCode = trim(
                $input['version_code'] ?? $existing['version_code']
            );

            $sourceType = strtoupper(
                trim($input['source_type'] ?? $existing['source_type'])
            );

            if ($name === '') {
                throw new InvalidArgumentException(
                    'Nama data source wajib diisi.'
                );
            }

            if ($versionCode === '') {
                throw new InvalidArgumentException(
                    'Version code wajib diisi.'
                );
            }

            if (!in_array($sourceType, ['FILE', 'URL'], true)) {
                throw new InvalidArgumentException(
                    'Source type harus FILE atau URL.'
                );
            }

            // 4. Mapping.
            $mappingFields = [
                'nik_key',
                'no_kk_key',
                'name_key',
                'region_key',
                'village_key',
                'address_key',
            ];

            $mapping = [];

            foreach ($mappingFields as $field) {
                $value = trim(
                    $input[$field] ?? $existing[$field]
                );

                if ($value === '') {
                    throw new InvalidArgumentException(
                        "{$field} wajib diisi."
                    );
                }

                if (strlen($value) > 255) {
                    throw new InvalidArgumentException(
                        "{$field} maksimal 255 karakter."
                    );
                }

                $mapping[$field] = $value;
            }

            // 5. Credentials dan options.
            $credentials = array_key_exists(
                'source_credentials',
                $input
            )
                ? $this->parseJson(
                    $input['source_credentials'],
                    'Source credentials'
                )
                : (
                    $existing['source_credentials'] !== null
                        ? json_decode(
                            $existing['source_credentials'],
                            true,
                            512,
                            JSON_THROW_ON_ERROR
                        )
                        : null
                );

            $options = array_key_exists(
                'source_options',
                $input
            )
                ? $this->parseJson(
                    $input['source_options'],
                    'Source options'
                )
                : (
                    $existing['source_options'] !== null
                        ? json_decode(
                            $existing['source_options'],
                            true,
                            512,
                            JSON_THROW_ON_ERROR
                        )
                        : null
                );

            // 6. Inisialisasi source.
            $fileName = null;
            $filePath = null;
            $sourceUrl = null;

            if ($sourceType === 'FILE') {

                $fileName = $existing['file_name'];
                $filePath = $existing['file_path'];

                $file = $_FILES['file'] ?? null;

                // Upload file baru jika tersedia.
                if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {

                    [$fileName, $filePath] = $this->uploadFile($file);

                    $storedFile = $filePath;
                } elseif ($existing['source_type'] !== 'FILE') {

                    throw new InvalidArgumentException(
                        'File sumber wajib diunggah ketika mengubah source type menjadi FILE.'
                    );
                }

                if (!$filePath) {
                    throw new InvalidArgumentException(
                        'File sumber belum tersedia.'
                    );
                }

                $credentials = null;
            }

            if ($sourceType === 'URL') {

                $sourceUrl = trim(
                    $input['source_url'] ?? (
                        $existing['source_type'] === 'URL'
                            ? $existing['source_url']
                            : ''
                    )
                );

                if (
                    $sourceUrl === '' ||
                    !filter_var($sourceUrl, FILTER_VALIDATE_URL)
                ) {
                    throw new InvalidArgumentException(
                        'Source URL tidak valid.'
                    );
                }

                $scheme = strtolower(
                    parse_url($sourceUrl, PHP_URL_SCHEME) ?? ''
                );

                if (!in_array($scheme, ['http', 'https'], true)) {
                    throw new InvalidArgumentException(
                        'Source URL harus menggunakan HTTP atau HTTPS.'
                    );
                }

                $fileName = null;
                $filePath = null;
                $credentials = $credentials;
            }

            // 7. Status.
            $status = strtoupper(
                trim($input['status'] ?? $existing['status'])
            );

            if (!in_array($status, ['ACTIVE', 'INACTIVE'], true)) {
                throw new InvalidArgumentException(
                    'Status harus ACTIVE atau INACTIVE.'
                );
            }

            // 8. Update database.
            $sql = "
                UPDATE data_sources SET
                    name = :name,
                    version_code = :version_code,
                    source_type = :source_type,
                    file_name = :file_name,
                    file_path = :file_path,
                    source_url = :source_url,
                    source_credentials = :source_credentials,
                    nik_key = :nik_key,
                    no_kk_key = :no_kk_key,
                    name_key = :name_key,
                    region_key = :region_key,
                    village_key = :village_key,
                    address_key = :address_key,
                    source_options = :source_options,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':id' => $id,
                ':name' => $name,
                ':version_code' => $versionCode,
                ':source_type' => $sourceType,
                ':file_name' => $fileName,
                ':file_path' => $filePath,
                ':source_url' => $sourceUrl,

                ':source_credentials' => $credentials !== null
                    ? json_encode($credentials, JSON_THROW_ON_ERROR)
                    : null,

                ':nik_key' => $mapping['nik_key'],
                ':no_kk_key' => $mapping['no_kk_key'],
                ':name_key' => $mapping['name_key'],
                ':region_key' => $mapping['region_key'],
                ':village_key' => $mapping['village_key'],
                ':address_key' => $mapping['address_key'],

                ':source_options' => $options !== null
                    ? json_encode($options, JSON_THROW_ON_ERROR)
                    : null,

                ':status' => $status
            ]);

            // 9. Hapus file lama setelah database berhasil update.
            if (
                $oldFilePath &&
                $oldFilePath !== $filePath &&
                is_file($oldFilePath)
            ) {
                @unlink($oldFilePath);
            }

            return Response::json(
                'Data source berhasil diperbarui.',
                [
                    'id' => $id,
                    'name' => $name,
                    'version_code' => $versionCode,
                    'source_type' => $sourceType,
                    'status' => $status
                ]
            );

        } catch (InvalidArgumentException $e) {

            if ($storedFile && is_file($storedFile)) {
                @unlink($storedFile);
            }

            return Response::json(
                $e->getMessage(),
                [],
                422
            );

        } catch (Throwable $e) {

            // Hapus file baru jika update database gagal.
            if ($storedFile && is_file($storedFile)) {
                @unlink($storedFile);
            }

            error_log(
                '[DataSourceController::update] ' .
                $e->getMessage()
            );

            return Response::json(
                'Gagal memperbarui data source. ' . $e->getMessage(),
                [],
                500
            );
        }
    }

    public function destroy(Request $request)
    {
        $sql = "DELETE FROM data_sources WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $request->params('id')
        ]);

        return Response::json(
            'Data source berhasil dihapus.',
            []
        );
    }

    public function activate(Request $request)
    {
        $sql = "UPDATE data_sources SET status = 'INACTIVE' WHERE 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        $sql = "UPDATE data_sources SET status = 'ACTIVE' WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $request->params('id')
        ]);

        return Response::json(
            'Data source berhasil diaktifkan.',
            []
        );
    }


    /**
     * Parse JSON configuration.
     */
    private function parseJson(
        mixed $value,
        string $label
    ): ?array {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_array($value)) {
            return $value;
        }

        try {
            $result = json_decode(
                $value,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $e) {
            throw new InvalidArgumentException(
                "{$label} harus berupa JSON valid."
            );
        }

        if (!is_array($result)) {
            throw new InvalidArgumentException(
                "{$label} harus berupa object JSON."
            );
        }

        return $result;
    }

    /**
     * Upload file source.
     */
    private function uploadFile(array $file): array
    {
        if (
            !isset($file['error']) ||
            $file['error'] !== UPLOAD_ERR_OK
        ) {
            throw new InvalidArgumentException(
                'Upload file gagal.'
            );
        }

        $maxSize = 20 * 1024 * 1024; // 20 MB

        if ($file['size'] > $maxSize) {
            throw new InvalidArgumentException(
                'Ukuran file maksimal 20 MB.'
            );
        }

        $originalName = basename($file['name']);

        $extension = strtolower(
            pathinfo($originalName, PATHINFO_EXTENSION)
        );

        $allowedExtensions = ['xlsx', 'xls', 'csv'];

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new InvalidArgumentException(
                'Format file harus XLSX, XLS, atau CSV.'
            );
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new InvalidArgumentException(
                'File upload tidak valid.'
            );
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowedMime = [
            'xlsx' => [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/zip',
                'application/octet-stream'
            ],
            'xls' => [
                'application/vnd.ms-excel',
                'application/octet-stream'
            ],
            'csv' => [
                'text/plain',
                'text/csv',
                'application/csv',
                'application/octet-stream'
            ]
        ];

        if (!in_array($mime, $allowedMime[$extension], true)) {
            throw new InvalidArgumentException(
                'Tipe file tidak sesuai dengan ekstensi.'
            );
        }

        if (
            !is_dir($this->storagePath) &&
            !mkdir($this->storagePath, 0750, true) &&
            !is_dir($this->storagePath)
        ) {
            throw new RuntimeException(
                'Gagal membuat direktori penyimpanan.'
            );
        }

        $storedName = bin2hex(random_bytes(16))
            . '.' . $extension;

        $destination = $this->storagePath
            . DIRECTORY_SEPARATOR
            . $storedName;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $destination
        )) {
            throw new RuntimeException(
                'Gagal menyimpan file.'
            );
        }

        return [
            $originalName,
            $destination
        ];
    }

    /**
     * GET /api/data-sources
     *
     * Daftar data source dengan pagination dan pencarian.
     */
    public function index(Request $request)
    {
        try {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $limit = min(100, max(1, (int) ($_GET['limit'] ?? 10)));
            $offset = ($page - 1) * $limit;

            $search = trim($_GET['search'] ?? '');
            $type = strtoupper(trim($_GET['source_type'] ?? ''));
            $status = strtoupper(trim($_GET['status'] ?? ''));

            $where = [];
            $params = [];

            if ($search !== '') {
                $where[] = "(name LIKE :search OR version_code LIKE :search)";
                $params[':search'] = "%{$search}%";
            }

            if ($type !== '') {
                if (!in_array($type, ['FILE', 'URL'], true)) {
                    throw new InvalidArgumentException('Source type tidak valid.');
                }

                $where[] = "source_type = :source_type";
                $params[':source_type'] = $type;
            }

            if ($status !== '') {
                if (!in_array($status, ['ACTIVE', 'INACTIVE'], true)) {
                    throw new InvalidArgumentException('Status tidak valid.');
                }

                $where[] = "status = :status";
                $params[':status'] = $status;
            }

            $whereSql = $where
                ? 'WHERE ' . implode(' AND ', $where)
                : '';

            // Total data.
            $countStmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM data_sources
                {$whereSql}
            ");

            $countStmt->execute($params);
            $total = (int) $countStmt->fetchColumn();

            // Data list.
            $sql = "
                SELECT
                    ds.id,
                    ds.name,
                    ds.version_code,
                    ds.source_type,
                    ds.file_name,
                    ds.source_url,
                    ds.status,
                    ds.created_at,
                    ds.updated_at,

                    (
                        SELECT COUNT(*)
                        FROM data_source_runs r
                        WHERE r.data_source_id = ds.id
                    ) AS total_runs,

                    (
                        SELECT MAX(r.created_at)
                        FROM data_source_runs r
                        WHERE r.data_source_id = ds.id
                    ) AS last_run_at,

                    (
                        SELECT r.status
                        FROM data_source_runs r
                        WHERE r.data_source_id = ds.id
                        ORDER BY r.id DESC
                        LIMIT 1
                    ) AS last_run_status

                FROM data_sources ds
                {$whereSql}
                ORDER BY ds.id DESC
                LIMIT :limit OFFSET :offset
            ";

            $stmt = $this->db->prepare($sql);

            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }

            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

            $stmt->execute();

            // $perPage = max(1, (int) $request->query('per_page', 10));

            $lists = [
                'data' => $stmt->fetchAll(PDO::FETCH_ASSOC),
                'meta' => [
                    'page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'last_page' => (int) ceil($total / $limit),
                    'from' => $total ? (($page - 1) * $limit) + 1 : 0,
                    'to' => min($page * $limit, $total),
                    // 'from' => $page,
                    // 'last_page' => $page,
                    // 'page' => $page,
                    // 'per_page' => $limit,
                    // 'total' => $total,
                    // 'total_pages' => (int) ceil($total / $limit)
                ]
            ];

            return [
                'message' => 'data retrieved',
                ...$lists
            ];

        } catch (InvalidArgumentException $e) {
            return [
                'message' => $e->getMessage(),
                'data' => []
            ];

        } catch (Throwable $e) {
            error_log('[DataSourceController::index] ' . $e->getMessage());

            return [
                'message' => 'Gagal mengambil data source.',
                'data' => []
            ];
        }
    }


    /**
     * GET /api/data-sources/{id}
     *
     * Detail data source.
     */
    public function show(Request $request)
    {
        $id = $request->params('id');
        try {
            $stmt = $this->db->prepare("
                SELECT
                    id,
                    name,
                    version_code,
                    source_type,
                    file_name,
                    source_url,
                    nik_key,
                    no_kk_key,
                    name_key,
                    region_key,
                    village_key,
                    source_options,
                    status,
                    created_at,
                    updated_at
                FROM data_sources
                WHERE id = ?
                LIMIT 1
            ");

            $stmt->execute([$id]);

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$data) {
                return Response::json(404, 0, 'Data source tidak ditemukan.');
            }

            $data['source_options'] = $data['source_options']
                ? json_decode($data['source_options'], true)
                : null;

            $stmt = $this->db->prepare("SELECT * FROM data_source_runs WHERE data_source_id = ?");

            $stmt->execute([$id]);

            $data['histories'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return Response::json('Detail data source berhasil diambil.', $data);

        } catch (Throwable $e) {
            error_log('[DataSourceController::show] ' . $e->getMessage());

            return Response::json('Gagal mengambil detail data source.', [], 500);
        }
    }


    /**
     * GET /api/data-sources/{id}/runs
     *
     * Riwayat eksekusi data source.
     */
    public function runs(Request $request)
    {
        $id = $request->params('id');
        try {
            $check = $this->db->prepare("
                SELECT id FROM data_sources WHERE id = ?
            ");

            $check->execute([$id]);

            if (!$check->fetchColumn()) {
                Response::json(404, 0, 'Data source tidak ditemukan.');
                return;
            }

            $page = max(1, (int) ($_GET['page'] ?? 1));
            $limit = min(100, max(1, (int) ($_GET['limit'] ?? 10)));
            $offset = ($page - 1) * $limit;

            $count = $this->db->prepare("
                SELECT COUNT(*)
                FROM data_source_runs
                WHERE data_source_id = ?
            ");

            $count->execute([$id]);

            $total = (int) $count->fetchColumn();

            $stmt = $this->db->prepare("
                SELECT
                    id,
                    data_source_id,
                    status,
                    attempts,
                    max_attempts,
                    total_records,
                    success_records,
                    failed_records,
                    error_message,
                    started_at,
                    completed_at,
                    created_at
                FROM data_source_runs
                WHERE data_source_id = ?
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset
            ");

            $stmt->bindValue(1, $id, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

            $stmt->execute();

            $lists = [
                'data' => $stmt->fetchAll(PDO::FETCH_ASSOC),
                'meta' => [
                    'page' => $page,
                    'limit' => $limit,
                    'total' => $total,
                    'total_pages' => (int) ceil($total / $limit)
                ]
            ];

            return [
                'Riwayat eksekusi berhasil diambil.', 
                ...$lists
            ];

        } catch (Throwable $e) {
            error_log('[DataSourceController::runs] ' . $e->getMessage());

            return Response::json('Gagal mengambil riwayat eksekusi.', [], 500);
        }
    }


    /**
     * GET /api/data-source-runs/{runId}
     *
     * Detail satu eksekusi.
     */
    public function runDetail(Request $request)
    {
        $runId = $request->params('runId');
        try {
            $stmt = $this->db->prepare("
                SELECT
                    r.id,
                    r.data_source_id,
                    ds.name AS data_source_name,
                    ds.version_code,
                    ds.source_type,
                    r.status,
                    r.attempts,
                    r.max_attempts,
                    r.total_records,
                    r.success_records,
                    r.failed_records,
                    r.error_message,
                    r.started_at,
                    r.completed_at,
                    r.created_at
                FROM data_source_runs r
                INNER JOIN data_sources ds
                    ON ds.id = r.data_source_id
                WHERE r.id = ?
                LIMIT 1
            ");

            $stmt->execute([$runId]);

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$data) {
                return Response::json('Riwayat eksekusi tidak ditemukan.', [], 404);
            }

            return Response::json('Detail eksekusi berhasil diambil.', $data);

        } catch (Throwable $e) {
            error_log('[DataSourceController::runDetail] ' . $e->getMessage());

            return Response::json('Gagal mengambil detail eksekusi.', [], 500);
        }
    }

    public function run(Request $request)
    {
        $id = $request->params('id');
        $db = Database::getConnection();

        try {
            $db->beginTransaction();

            /*
            * Lock data source agar dua request bersamaan
            * tidak membuat antrean untuk sumber yang sama.
            */
            $stmt = $db->prepare("
                SELECT
                    id,
                    name,
                    source_type,
                    status,
                    file_path,
                    source_url
                FROM data_sources
                WHERE id = :id
                LIMIT 1
                FOR UPDATE
            ");

            $stmt->execute(['id' => $id]);
            $source = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$source) {
                $db->rollBack();

                return Response::json(
                    'Data Source tidak ditemukan',
                    [],
                    404
                );
            }

            // Hanya Data Source aktif yang dapat dijalankan.
            if ($source['status'] !== 'ACTIVE') {
                $db->rollBack();

                return Response::json(
                    'Data Source tidak aktif',
                    [],
                    422
                );
            }

            // Validasi konfigurasi sumber.
            if ($source['source_type'] === 'FILE' && empty($source['file_path'])) {
                $db->rollBack();

                return Response::json(
                    'File sumber data belum tersedia',
                    [],
                    422
                );
            }

            if ($source['source_type'] === 'URL') {
                if (
                    empty($source['source_url']) ||
                    !filter_var($source['source_url'], FILTER_VALIDATE_URL)
                ) {
                    $db->rollBack();

                    return Response::json(
                        'URL sumber data tidak valid',
                        [],
                        422
                    );
                }

                $scheme = strtolower(
                    parse_url($source['source_url'], PHP_URL_SCHEME) ?? ''
                );

                if (!in_array($scheme, ['http', 'https'], true)) {
                    $db->rollBack();

                    return Response::json(
                        'URL hanya boleh menggunakan HTTP atau HTTPS',
                        [],
                        422
                    );
                }
            }

            /*
            * Cegah antrean ganda.
            * Pemeriksaan ini aman terhadap request bersamaan
            * karena baris data_sources sudah dikunci.
            */
            $check = $db->prepare("
                SELECT id, status
                FROM data_source_runs
                WHERE data_source_id = :data_source_id
                AND status IN ('PENDING', 'PROCESSING')
                ORDER BY id DESC
                LIMIT 1
            ");

            $check->execute([
                'data_source_id' => $id
            ]);

            $existingRun = $check->fetch(PDO::FETCH_ASSOC);

            if ($existingRun) {
                $db->rollBack();

                return Response::json(
                    'Data Source sedang memiliki proses eksekusi',
                    [
                        'run_id' => (int) $existingRun['id'],
                        'run_status' => $existingRun['status']
                    ],
                    409
                );
            }

            // Masukkan pekerjaan ke antrean.
            $insert = $db->prepare("
                INSERT INTO data_source_runs (
                    data_source_id,
                    status,
                    total_records,
                    success_records,
                    failed_records,
                    attempts,
                    max_attempts,
                    available_at,
                    created_at,
                    updated_at
                ) VALUES (
                    :data_source_id,
                    'PENDING',
                    0,
                    0,
                    0,
                    0,
                    3,
                    NOW(),
                    NOW(),
                    NOW()
                )
            ");

            $insert->execute([
                'data_source_id' => $id
            ]);

            $runId = (int) $db->lastInsertId();

            $db->commit();

            return Response::json(
                'Pekerjaan sinkronisasi berhasil dimasukkan ke antrean',
                [
                    'run_id' => $runId,
                    'data_source_id' => $id,
                    'data_source_name' => $source['name'],
                    'status' => 'PENDING'
                ],
                201
            );

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log(
                '[DataSourceController::run] ' . $e->getMessage()
            );

            return Response::json(
                'Gagal membuat antrean sinkronisasi',
                [],
                500
            );
        }
    }


    public function downloadSource(Request $request)
    {
        try {
            $id = (int) $request->params('id');

            if ($id <= 0) {
                throw new InvalidArgumentException(
                    'ID data source tidak valid.'
                );
            }

            // 1. Ambil data source dari database.
            $stmt = $this->db->prepare("
                SELECT id, name, source_type, file_name, file_path
                FROM data_sources
                WHERE id = :id
                LIMIT 1
            ");

            $stmt->execute([':id' => $id]);

            $source = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$source) {
                return Response::json(
                    'Data source tidak ditemukan.',
                    [],
                    404
                );
            }

            // 2. Pastikan source berupa FILE.
            if ($source['source_type'] !== 'FILE') {
                return Response::json(
                    'Data source ini tidak menggunakan file.',
                    [],
                    422
                );
            }

            if (empty($source['file_path'])) {
                return Response::json(
                    'File tidak ditemukan pada data source.',
                    [],
                    404
                );
            }

            // 3. Ambil relative path dari file_path database.
            // Mendukung separator Windows maupun Linux.
            $dbPath = str_replace(
                '\\',
                '/',
                $source['file_path']
            );

            if (!preg_match(
                '~(?:^|/)(storage/data-sources/.+)$~i',
                $dbPath,
                $matches
            )) {
                throw new RuntimeException(
                    'Format file path tidak valid.'
                );
            }

            $relativePath = $matches[1];

            // 4. Tentukan root project.
            // Sesuaikan APP_ROOT dengan konfigurasi aplikasi Anda.
            $projectRoot = dirname(__DIR__, 2);

            $storageRoot = realpath(
                $projectRoot . '/storage'
            );

            if ($storageRoot === false) {
                throw new RuntimeException(
                    'Direktori storage tidak ditemukan.'
                );
            }

            // 5. Resolusi lokasi file.
            $relativeFile = substr(
                $relativePath,
                strlen('storage/')
            );

            $filePath = realpath(
                $storageRoot . DIRECTORY_SEPARATOR .
                str_replace(
                    '/',
                    DIRECTORY_SEPARATOR,
                    $relativeFile
                )
            );

            // Validasi agar file tidak keluar dari direktori storage.
            if (
                $filePath === false ||
                !str_starts_with(
                    $filePath,
                    $storageRoot . DIRECTORY_SEPARATOR
                ) ||
                !is_file($filePath) ||
                !is_readable($filePath)
            ) {
                return Response::json(
                    'File tidak ditemukan atau tidak dapat diakses.',
                    [],
                    404
                );
            }

            // 6. Nama file download.
            $downloadName = $source['file_name']
                ?: basename($filePath);

            $downloadName = basename(
                str_replace('\\', '/', $downloadName)
            );

            // 7. Tentukan MIME type.
            $mimeType = mime_content_type($filePath)
                ?: 'application/octet-stream';

            // 8. Kirim file.
            if (ob_get_level()) {
                while (ob_get_level()) {
                    ob_end_clean();
                }
            }

            header('Content-Description: File Transfer');
            header('Content-Type: ' . $mimeType);
            header(
                'Content-Disposition: attachment; filename="' .
                addcslashes($downloadName, '"\\') .
                '"; filename*=UTF-8\'\'' .
                rawurlencode($downloadName)
            );
            header('Content-Length: ' . filesize($filePath));
            header('Cache-Control: private, no-store, no-cache');
            header('Pragma: no-cache');
            header('Expires: 0');

            readfile($filePath);
            exit;

        } catch (InvalidArgumentException $e) {

            return Response::json(
                $e->getMessage(),
                [],
                422
            );

        } catch (Throwable $e) {

            error_log(
                '[DataSourceController::download] ' .
                $e->getMessage()
            );

            return Response::json(
                'Gagal mengunduh file.',
                [],
                500
            );
        }
    }

}
