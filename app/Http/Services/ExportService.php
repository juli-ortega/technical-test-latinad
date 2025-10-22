<?php

namespace App\Http\Services;

use App\Jobs\ProcessExport;
use App\Models\Export;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class ExportService
{
    public function createExport(array $filters): Export
    {
        $export = Export::create([
            'user_id' => auth()->id(),
            'filters' => $filters,
            'status' => 'pending',
            'expires_at' => Carbon::now()->addDay(),
        ]);

        ProcessExport::dispatch($export);

        return $export;
    }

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