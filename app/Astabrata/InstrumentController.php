<?php

namespace App\Astabrata;

use App\Modules\Document\DocumentRenderer;
use App\Modules\Document\DocumentService;
use App\Modules\Document\PdfGenerator;
use InvalidArgumentException;
use Libraries\Request;
use Libraries\Response;
use Libraries\Database as DB;
use RuntimeException;
use Throwable;

class InstrumentController {

    static function load(Request $request){
        $instruments = config('instruments');
        $code = $request->query('code');
        $id   = $request->params('id', 0);
        $instrument = $instruments[$code] ?? [];

        if($id)
        {
            $instrument['source'] = self::query()->where('data_source_items.id', $id)->first();
        }
        return Response::json('instrument retrieved', $instrument);
    }

    static function query(){
        return DB::table('data_source_items')
                ->select('data_source_items.*, data_sources.id data_source_id, regions.name region_name, villages.name village_name, CASE WHEN candidates.nik THEN 1 ELSE 0 END is_identificated')
                ->leftJoin('data_source_runs','data_source_runs.id','=','data_source_items.data_source_run_id')
                ->leftJoin('data_sources','data_sources.id','=','data_source_runs.data_source_id')
                ->leftJoin('regions','regions.code','=','data_source_items.region_code')
                ->leftJoin('candidates','candidates.nik','=','data_source_items.nik')
                ->leftJoin('villages','villages.code','=','data_source_items.village_code');
    }

    static function create(Request $request){
        try {
            DB::beginTransaction();
            //code...
            $payload = $request->body();
            $candidateId = $request->body('candidate_id', 0);
            if(!$candidateId){
                $data_source_item = DB::table('data_source_items')->where('nik', $payload['nik'])->first();
                $candidateId = DB::table('candidates')->insert([
                    'data_source_item_id' => $data_source_item->id,
                    'nik' => $data_source_item->nik,
                    'no_kk' => $data_source_item->no_kk,
                    'name' => $data_source_item->name,
                    'village_code' => $data_source_item->village_code,
                    'village_name' => $payload['village_name'],
                    'region_code' => $data_source_item->region_code,
                    'region_name' => $payload['region_name'],
                    'address' => $payload['address'],
                    'metadata' => $data_source_item->metadata,
                ]);
            }

            $instruments = config('instruments');
            $code = $payload['code'];
            $instrument = $instruments[$code] ?? [];

            $validator = new InstrumentValidator;
            $validation = $validator->validate($instrument, $payload);

            if (!$validation['valid']) {
                return Response::json('Data belum lengkap atau tidak valid.', $validation, 400);
            }

            $formData = $validation['data'];
            $result = $validation['results'];

            DB::table('candidate_instruments')->insert([
                'candidate_id' => $candidateId,
                'code' => $code,
                'form_data' => json_encode($formData),
                'result' => json_encode($result),
                'eligible_next_stage' => $result['eligible_next_stage'],
                'created_by' => $request->user()->id
            ]);

            DB::commit();

            return Response::json('Data berhasil di simpan', []);
        } catch (\Throwable $th) {
            //throw $th;

            DB::rollBack();
            return Response::json('Data gagal di simpan. ' . $th->getMessage(), [], 400);
        }
        
    }

    static function patchStatus(Request $request){
        $id = $request->params('id');

        $instrument = DB::table('candidate_instruments')->where('id', $id)->first();
        $status = $request->body('status');

        DB::table('candidate_instruments')->where('id', $id)->update([
            'status' => $request->body('status')
        ]);

        if($status == 'publish')
        {
            $instruments = config('instruments');
            $selectedInstrument = $instruments[$instrument->code];
    
            if(isset($selectedInstrument['lifecycle']['upload']['after_uploaded']) && $selectedInstrument['lifecycle']['upload']['after_uploaded'] == 'trigger_next_stage')
            {
                $next = $selectedInstrument['next_instrument'];
                $nextInstrument = DB::table('candidate_instruments')->where('code', $next)->where('candidate_id', $instrument->candidate_id)->first();
                if(!$nextInstrument)
                {
                    DB::table('candidate_instruments')->insert([
                        'candidate_id' => $instrument->candidate_id,
                        'code' => $next,
                        'status' => 'draft',
                        'eligible_next_stage' => $instrument->eligible_next_stage,
                        'created_by' => $request->user()->id
                    ]);
                }
            }
        }

    }

    static function print(Request $request)
    {
        $renderer = new DocumentRenderer('app/Modules/Document/Templates');

        $pdfGenerator = new PdfGenerator();

        $documentService = new DocumentService($renderer, $pdfGenerator);
        $service = $documentService->generate($request->params('id'), $request->user()->id);

        header('Content-Type: application/pdf');
        header(
            'Content-Disposition: inline; filename="'.$service['form_data']['code'].'-'.$service['form_data']['candidate']->nik.'.pdf"'
        );
        header('Content-Length: ' . strlen($service['output']));

        echo $service['output'];
        exit;
    }

    static function upload(Request $request)
    {
        $file = $_FILES['attachment'] ?? null;

        if (!$file) {
            throw new \InvalidArgumentException(
                'File wajib diunggah.'
            );
        }

        [$fileName, $filePath] = self::uploadFile($file);

        $id = $request->params('id');

        DB::table('candidate_instruments')->where('id', $id)->update([
            'attachment_url' => $filePath
        ]);

        return Response::json('Berkas berhasil diupload.', []);
    }

    static function uploadFile(array $file): array
    {
        if (
            !isset($file['error']) ||
            $file['error'] !== UPLOAD_ERR_OK
        ) {
            throw new \InvalidArgumentException(
                'Upload file gagal.'
            );
        }

        $maxSize = 20 * 1024 * 1024; // 20 MB

        if ($file['size'] > $maxSize) {
            throw new \InvalidArgumentException(
                'Ukuran file maksimal 20 MB.'
            );
        }

        $originalName = basename($file['name']);

        $extension = strtolower(
            pathinfo($originalName, PATHINFO_EXTENSION)
        );

        $allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg'];

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new \InvalidArgumentException(
                'Format file harus pdf, png, jpeg, atau jpg.'
            );
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new \InvalidArgumentException(
                'File upload tidak valid.'
            );
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowedMime = [
            'pdf' => [
                'application/pdf',
                'application/octet-stream'
            ],
            'png' => [
                'image/png',
                'application/octet-stream'
            ],
            'jpg' => [
                'image/jpeg',
                'application/octet-stream'
            ],
            'jpeg' => [
                'image/jpeg',
                'application/octet-stream'
            ]
        ];

        if (!in_array($mime, $allowedMime[$extension], true)) {
            throw new \InvalidArgumentException(
                'Tipe file tidak sesuai dengan ekstensi.'
            );
        }

        $storagePath = dirname(__DIR__, 2) . '/storage/attachments';

        if (
            !is_dir($storagePath) &&
            !mkdir($storagePath, 0750, true) &&
            !is_dir($storagePath)
        ) {
            throw new \RuntimeException(
                'Gagal membuat direktori penyimpanan.'
            );
        }

        $storedName = bin2hex(random_bytes(16)) . '.' . $extension;

        $destination = $storagePath . DIRECTORY_SEPARATOR . $storedName;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $destination
        )) {
            throw new \RuntimeException(
                'Gagal menyimpan file.'
            );
        }

        return [
            $originalName,
            $destination
        ];
    }

    static function download(Request $request){
        try {
            $id = (int) $request->params('id');

            if ($id <= 0) {
                throw new InvalidArgumentException(
                    'Lampiran tidak valid.'
                );
            }

            $instrument = DB::table('candidate_instruments')->where('id', $id)->first();

            if (!$instrument) {
                return Response::json(
                    'Instrumen tidak ditemukan.',
                    [],
                    404
                );
            }

            
            if (empty($instrument->attachment_url)) {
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
                $instrument->attachment_url
            );

            if (!preg_match(
                '~(?:^|/)(storage/attachments/.+)$~i',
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
            $downloadName = basename($filePath);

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
                '[Instrument::download] ' .
                $e->getMessage()
            );

            return Response::json(
                'Gagal mengunduh file.',
                [],
                500
            );
        }
    }

    static function submissionUpload(Request $request)
    {
        $file = $_FILES['attachment'] ?? null;

        if (!$file) {
            throw new \InvalidArgumentException(
                'File wajib diunggah.'
            );
        }

        [$fileName, $filePath] = self::uploadFile($file);

        $id = $request->params('id');

        
        DB::table('submissions')->where('id', $id)->update([
            'attachment_url' => $filePath
        ]);
            
        // $submission = DB::table('submissions')->where('id', $id)->first();
        // $instruments = config('instruments');
        // $selectedInstrument = $instruments[$submission->code];

        // $candidates = DB::table('submission_candidates')
        //                 ->select('candidates.*')
        //                 ->leftJoin('candidates', 'candidates.id', '=','submission_candidates.candidate_id')
        //                 ->where('submission_candidates.submission_id', $id)
        //                 ->get();

        // foreach($candidates as $candidate)
        // {
        //     $candidateInstrument = DB::table('candidate_instruments')->where('code', $submission->code)->where('candidate_id', $candidate->id)->first();
        //     if(!$candidateInstrument)
        //     {
        //         DB::table('candidate_instruments')
        //                 ->insert([
        //                     'candidate_id' => $candidate->id,
        //                     'code' => $submission->code,
        //                     'status' => 'draft',
        //                     'eligible_next_stage' => 1,
        //                     'created_by' => $request->user()->id,
        //                     'attachment_url' => $filePath
        //                 ]);
        //     }
        // }

        // if(isset($selectedInstrument['lifecycle']['upload']['after_uploaded']) && $selectedInstrument['lifecycle']['upload']['after_uploaded'] == 'trigger_next_stage')
        // {
        //     $next = $selectedInstrument['next_instrument'];
        //     foreach($candidates as $candidate)
        //     {
        //         $nextInstrument = DB::table('candidate_instruments')->where('code', $next)->where('candidate_id', $instrument->candidate_id)->first();
        //         if(!$nextInstrument)
        //         {
        //             DB::table('candidate_instruments')->insert([
        //                 'candidate_id' => $candidate->id,
        //                 'code' => $next,
        //                 'status' => 'draft',
        //                 'eligible_next_stage' => 1,
        //                 'created_by' => $request->user()->id
        //             ]);
        //         }
        //     }
        // }

        return Response::json('Berkas berhasil diupload.', []);
    }

    static function submissionDownload(Request $request){
        try {
            $id = (int) $request->params('submission_id');

            if ($id <= 0) {
                throw new InvalidArgumentException(
                    'Lampiran tidak valid.'
                );
            }

            $submission = DB::table('submissions')->where('id', $id)->first();

            if (!$submission) {
                return Response::json(
                    'Pengajuan tidak ditemukan.',
                    [],
                    404
                );
            }

            
            if (empty($submission->attachment_url)) {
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
                $submission->attachment_url
            );

            if (!preg_match(
                '~(?:^|/)(storage/attachments/.+)$~i',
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
            $downloadName = basename($filePath);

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
                '[Instrument::download] ' .
                $e->getMessage()
            );

            return Response::json(
                'Gagal mengunduh file.',
                [],
                500
            );
        }
    }

    static function submissionPrint(Request $request)
    {
        $renderer = new DocumentRenderer('app/Modules/Document/Templates');

        $pdfGenerator = new PdfGenerator();

        $documentService = new DocumentService($renderer, $pdfGenerator);
        $service = $documentService->generateSubmission($request->params('id'), $request->user()->id);

        header('Content-Type: application/pdf');
        header(
            'Content-Disposition: inline; filename="'.$service['form_data']->code.'.pdf"'
        );
        header('Content-Length: ' . strlen($service['output']));

        echo $service['output'];
        exit;
    }

}