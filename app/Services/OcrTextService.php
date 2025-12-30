<?php

namespace App\Services;

class OcrTextService
{
    public static function extractText(string $pdfPath): ?string
    {
        if (!file_exists($pdfPath)) {
            return null;
        }

        $tempDir = storage_path('app/ocr/'.uniqid());
        mkdir($tempDir, 0777, true);

        // 1️⃣ Convert PDF → PNG (high quality, table-safe)
        shell_exec(sprintf(
            'pdftoppm -r 300 -gray -png "%s" "%s/page"',
            $pdfPath,
            $tempDir
        ));

        $pages = glob($tempDir.'/page-*.png');
        $finalText = '';

        foreach ($pages as $i => $img) {

            // 2️⃣ OCR for tables + mixed layout
            $text = trim(shell_exec(sprintf(
                'tesseract "%s" stdout --oem 3 --psm 4 2>NUL',
                $img
            )));

            // 3️⃣ Diagram / image-only detection
            if (strlen($text) < 40) {
                $finalText .= "\n[DIAGRAM / IMAGE PAGE — infer structure]\n";
            } else {
                $finalText .= "\n--- PAGE ".($i+1)." ---\n".$text."\n";
            }
        }

        // Cleanup
        foreach (glob("$tempDir/*") as $f) unlink($f);
        rmdir($tempDir);

        return trim($finalText) ?: null;
    }
}
