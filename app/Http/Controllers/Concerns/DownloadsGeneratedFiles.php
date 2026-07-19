<?php

namespace App\Http\Controllers\Concerns;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

trait DownloadsGeneratedFiles
{
    /**
     * Stream a generated file to the client and delete it once sent.
     */
    protected function downloadAndDelete(string $filePath, string $filename): BinaryFileResponse
    {
        return response()->download($filePath, $filename)->deleteFileAfterSend(true);
    }
}
