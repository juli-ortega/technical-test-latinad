<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportRequest;
use App\Http\Services\ExportService;
use App\Models\Export;
use Gate;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ExportController
{
    protected $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    public function solicit(ExportRequest $request)
    {
        $export = $this->exportService->createExport($request->validated());
        return response()->json(['export_id' => $export->id], Response::HTTP_ACCEPTED);
    }

    public function consult(Export $export)
    {
        Gate::authorize('view', $export);
        return response()->json($this->exportService->getExportStatus($export));
    }

    public function download(Export $export)
    {
        Gate::authorize('download', $export);

        if ($export->status !== 'ready' || !$export->path) {
            abort(404, 'Archivo no disponible');
        }

        if ($export->expires_at->isPast()) {
            abort(403, 'El enlace de descarga ha expirado');
        }

        return Storage::disk('public')->download($export->path);
    }

}
