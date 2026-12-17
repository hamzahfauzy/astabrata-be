<?php

namespace App\Modules\Document;

use Libraries\Database as DB;

final class DocumentService
{
    public function __construct(private readonly DocumentRenderer $renderer, private readonly PdfGenerator $pdfGenerator) {}

    public function generate(
        int $submissionId,
        int $userId,
        string $mode = 'pdf'
    ): array {

        $submission = DB::table('candidate_instruments')->where('candidate_instruments.id', $submissionId)->where('created_by', $userId)->first();

        if (!$submission) {
            throw new \RuntimeException(
                'Submission tidak ditemukan.'
            );
        }

        $creator = DB::table('users')
                ->select('users.*, regions.name region_name, villages.name village_name, instances.name instance_name,instances.leader_name, instances.leader_id')
                ->leftJoin('user_assignment','user_assignment.user_id','=','users.id')
                ->leftJoin('instances','instances.id','=','user_assignment.model_id AND user_assignment.model_name = "instances"')
                ->leftJoin('regions','regions.id','=','instances.region_id')
                ->leftJoin('villages','villages.id','=','instances.village_id')
                ->where('users.id', $submission->created_by)
                ->first();

        $instruments = config('instruments');
        $config = $instruments[$submission->code];

        $documentConfig = $config['document'] ?? [];

        if (empty($documentConfig['enabled'])) {
            throw new \RuntimeException(
                'Dokumen tidak diaktifkan untuk instrumen ini.'
            );
        }

        $data = json_decode(
            $submission->form_data ?? "[]",
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $data['candidate'] = DB::table('candidates')->where('id', $submission->candidate_id)->first();

        $data['creator'] = $creator;
        $data['code'] = $submission->code;
        $data['created_at'] = $submission->created_at;

        $html = $this->renderer->render(
            $documentConfig['template'],
            $documentConfig,
            $data
        );

        if ($mode === 'html') {
            return ['output' => $html];
        }

        return [
            'output' => $this->pdfGenerator->generate(
                $html,
                $documentConfig
            ),
            'form_data' => $data
        ];
    }

    public function generateSubmission(
        int $submissionId,
        int $userId,
        string $mode = 'pdf'
    ): array {

        $submission = DB::table('submissions')->where('id', $submissionId)->where('created_by', $userId)->first();

        if (!$submission) {
            throw new \RuntimeException(
                'Submission tidak ditemukan.'
            );
        }

        $creator = DB::table('users')
                ->select('users.*, regions.name region_name, villages.name village_name, instances.name instance_name,instances.leader_name, instances.leader_id')
                ->leftJoin('user_assignment','user_assignment.user_id','=','users.id')
                ->leftJoin('instances','instances.id','=','user_assignment.model_id AND user_assignment.model_name = "instances"')
                ->leftJoin('regions','regions.id','=','instances.region_id')
                ->leftJoin('villages','villages.id','=','instances.village_id')
                ->where('users.id', $submission->created_by)
                ->first();

        $instruments = config('instruments');
        $config = $instruments[$submission->code];

        $documentConfig = $config['document'] ?? [];

        if (empty($documentConfig['enabled'])) {
            throw new \RuntimeException(
                'Dokumen tidak diaktifkan untuk instrumen ini.'
            );
        }

        $submission->candidates = DB::table('submission_candidates')
                            ->select('submission_candidates.*, candidates.nik, candidates.name, candidates.no_kk, villages.name village_name, villages.id village_id, regions.id region_id, regions.name region_name')
                            ->leftJoin('candidates','candidates.id','=','submission_candidates.candidate_id')
                            ->leftJoin('regions','regions.code','=','candidates.region_code')
                            ->leftJoin('villages','villages.code','=','candidates.village_code')
                            ->where('submission_candidates.submission_id', $submissionId)
                            ->get();

        $submission->creator = $creator;
        $submission->code = $submission->code;

        $html = $this->renderer->render(
            $documentConfig['template'],
            $documentConfig,
            json_decode(json_encode($submission), 1)
        );

        if ($mode === 'html') {
            return ['output' => $html];
        }

        return [
            'output' => $this->pdfGenerator->generate(
                $html,
                $documentConfig
            ),
            'form_data' => $submission
        ];
    }
}