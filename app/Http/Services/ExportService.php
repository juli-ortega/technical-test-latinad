<?php

namespace App\Http\Services;

use App\Jobs\ProcessExport;
use App\Models\Export;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;

class ExportService
{
    /**
     * Create a new export request
     * @param array $filters
     * @return \App\Models\Export
     */
    public function createExport(array $filters): Export
    {
        $export = Export::create([
            'user_id' => auth()->id(),
            'filters' => $filters,
            'expires_at' => Carbon::now()->addDay(),
        ]);

        ProcessExport::dispatch($export); // Dispatch the job to process the export

        return $export;
    }

    /**
     * Get the status of an export
     * @param \App\Models\Export $export
     * @return array
     */
    public function getExportStatus(Export $export)
    {
        if ($export->status === 'ready' && $export->path) {
            return [
                'status' => $export->status,
                'download_url' => $this->getDownloadUrl($export),
                'expires_at' => $export->expires_at,
            ];
        }

        return [
            'status' => $export->status,
            'error' => $export->error,
        ];
    }

    private function getDownloadUrl(Export $export): string
    {
        return URL::signedRoute('exports.download', ['export' => $export->id], $export->expires_at);
    }
}