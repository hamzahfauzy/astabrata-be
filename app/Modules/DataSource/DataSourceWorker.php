<?php

declare(strict_types=1);

use Libraries\Database;
use App\Modules\DataSource\DataSourceProcessor;
use App\Modules\DataSource\DataSourceQueue;

set_time_limit(0);
ini_set('memory_limit', '512M');

$running = true;

if (function_exists('pcntl_async_signals')) {
    pcntl_async_signals(true);

    pcntl_signal(SIGTERM, function () use (&$running) {
        $running = false;
    });

    pcntl_signal(SIGINT, function () use (&$running) {
        $running = false;
    });
}

// Database::connection() diasumsikan mengembalikan PDO.
$db = Database::getConnection();

$queue = new DataSourceQueue($db);
$processor = new DataSourceProcessor($db);

$workerId = $queue->getWorkerId();


function workerLog(string $message): void
{
    $logFile = dirname(__DIR__, 3) . '/logs/data-source-worker.log';

    $line = sprintf(
        "[%s] %s\n",
        date('Y-m-d H:i:s'),
        $message
    );

    file_put_contents(
        $logFile,
        $line,
        FILE_APPEND | LOCK_EX
    );

    echo $line;
}

workerLog("Worker started: {$workerId}");

while ($running) {
    try {
        $queue->recoverStaleJobs();
        $job = $queue->claim();

        if (!$job) {
            // Tidak ada pekerjaan, tunggu 3 detik.
            sleep(3);
            continue;
        }

        $jobId = (int) $job['id'];

        workerLog("Processing job #{$jobId}");

        try {
            $processor->process($job);

            $queue->complete($jobId);

            workerLog("Job #{$jobId} completed.");

        } catch (Throwable $e) {
            $queue->fail($job, $e);

            workerLog(
                "Job #{$jobId} failed: " . $e->getMessage()
            );
        }

    } catch (Throwable $e) {
        workerLog(
            "Worker error: " . $e->getMessage()
        );

        sleep(5);
    }
}

workerLog("Worker stopped: {$workerId}");