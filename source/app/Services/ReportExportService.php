<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportService
{
    public static function csv($filename, $headers, $rows)
    {
        return response()->streamDownload(function () use ($headers, $rows) {

            $handle = fopen('php://output', 'w');

            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);

        }, $filename.'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
