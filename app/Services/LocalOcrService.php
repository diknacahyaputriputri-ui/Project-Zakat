<?php

namespace App\Services;

class LocalOcrService
{
    public function scan(string $imagePath): ?string
    {
        if (!file_exists($imagePath)) {
            return null;
        }

        // Path tesseract untuk Windows
        $tesseractPath = "\"C:\\Program Files\\Tesseract-OCR\\tesseract.exe\"";

        // Output file path (tanpa extension)
        $output = storage_path('app/ocr_output_' . time());

        // Command OCR
        $command = "$tesseractPath \"$imagePath\" \"$output\" -l ind+eng 2>&1";

        // Jalankan OCR dan tangkap output/ error
        $result = shell_exec($command);

        // Debug (opsional)
        // dd($command, $result);

        // File output dari Tesseract
        $txtFile = $output . '.txt';

        if (file_exists($txtFile)) {
            $text = file_get_contents($txtFile);
            unlink($txtFile);
            return $text;
        }

        return null;
    }
}
