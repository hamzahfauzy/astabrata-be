<?php

namespace App\Modules\Document;

final class DocumentRenderer
{
    public function __construct(
        private readonly string $templatePath
    ) {}

    public function render(
        string $template,
        array $config,
        array $data
    ): string {
        $file = rtrim($this->templatePath, '/')
            . '/'
            . $template
            . '.php';

        if (!is_file($file)) {
            throw new \RuntimeException(
                "Document template tidak ditemukan: {$template}"
            );
        }

        ob_start();

        try {
            require $file;
            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }
}