<?php

namespace App\Services;

class PdfTextService
{
    public static function extractText(string $path): ?string
    {
        if (!file_exists($path)) {
            return null;
        }

        $cmd = '"' . env('PDFTOTEXT_PATH', 'pdftotext') . "\" \"$path\" -";
        $output = shell_exec($cmd);

        return trim($output) ?: null;
    }
}
