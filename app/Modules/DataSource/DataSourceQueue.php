<?php

namespace App\Modules\DataSource;

use PDO;
use Throwable;

class DataSourceQueue
{
    private PDO $db;
    private string $workerId;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->workerId = gethostname() . '-' . getmypid();
    }

    public function getWorkerId(): string
    {
        return $this->workerId;
    }

    /**
     * Mengambil satu job dari queue.
     * SKIP LOCKED memungkinkan beberapa worker bekerja bersamaan.
     */
    public function claim(): ?array
    {
        $this->db->beginTransaction();

        try {
            $sql = "
                SELECT *
                FROM data_source_runs
                WHERE status = 'PENDING'
                  AND available_at <= NOW()
                  AND attempts < max_attempts
                ORDER BY id ASC
                LIMIT 1
                FOR UPDATE SKIP LOCKED
            ";

            $stmt = $this->db->query($sql);
            $job = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$job) {
                $this->db->commit();
                return null;
            }

            $update = $this->db->prepare("
                UPDATE data_source_runs
                SET
                    status = 'PROCESSING',
                    attempts = attempts + 1,
                    locked_at = NOW(),
                    locked_by = ?,
                    started_at = COALESCE(started_at, NOW())
                WHERE id = ?
            ");

            $update->execute([
                $this->workerId,
                $job['id']
            ]);

            $this->db->commit();

            $job['attempts']++;

            return $job;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Menandai job berhasil.
     */
    public function complete(int $jobId): void
    {
        $stmt = $this->db->prepare("
            UPDATE data_source_runs
            SET
                status = CASE
                    WHEN failed_records > 0 THEN 'PARTIAL'
                    ELSE 'SUCCESS'
                END,
                completed_at = NOW(),
                locked_at = NULL,
                locked_by = NULL
            WHERE id = ?
            AND locked_by = ?
            AND status = 'PROCESSING'
        ");

        $stmt->execute([
            $jobId,
            $this->workerId
        ]);
    }

    /**
     * Mengatur retry atau menandai job gagal permanen.
     */
    public function fail(
        array $job,
        Throwable $error
    ): void {
        $attempts = (int) $job['attempts'];
        $maxAttempts = (int) $job['max_attempts'];

        $retryDelays = [10, 30, 60];
        $delay = $retryDelays[
            min(max($attempts - 1, 0), count($retryDelays) - 1)
        ];

        $errorMessage = substr(
            $error->getMessage(),
            0,
            5000
        );

        if ($attempts < $maxAttempts) {
            $stmt = $this->db->prepare("
                UPDATE data_source_runs
                SET
                    status = 'PENDING',
                    available_at = DATE_ADD(
                        NOW(),
                        INTERVAL ? SECOND
                    ),
                    locked_at = NULL,
                    locked_by = NULL,
                    error_message = ?
                WHERE id = ?
                  AND locked_by = ?
            ");

            $stmt->execute([
                $delay,
                $errorMessage,
                $job['id'],
                $this->workerId
            ]);

        } else {
            $stmt = $this->db->prepare("
                UPDATE data_source_runs
                SET
                    status = 'FAILED',
                    failed_at = NOW(),
                    completed_at = NOW(),
                    locked_at = NULL,
                    locked_by = NULL,
                    error_message = ?
                WHERE id = ?
                  AND locked_by = ?
            ");

            $stmt->execute([
                $errorMessage,
                $job['id'],
                $this->workerId
            ]);
        }
    }

    public function recoverStaleJobs(): void
    {
        // Job yang melewati 15 menit tanpa lock aktif
        // dikembalikan ke queue atau dinyatakan gagal.

        $this->db->exec("
            UPDATE data_source_runs
            SET
                status = CASE
                    WHEN attempts >= max_attempts THEN 'FAILED'
                    ELSE 'PENDING'
                END,

                available_at = NOW(),

                failed_at = CASE
                    WHEN attempts >= max_attempts THEN NOW()
                    ELSE failed_at
                END,

                completed_at = CASE
                    WHEN attempts >= max_attempts THEN NOW()
                    ELSE completed_at
                END,

                error_message = 'Worker timeout or terminated.',

                locked_at = NULL,
                locked_by = NULL

            WHERE status = 'PROCESSING'
            AND locked_at < DATE_SUB(NOW(), INTERVAL 15 MINUTE)
        ");
    }

}
