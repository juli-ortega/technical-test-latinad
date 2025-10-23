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

    /**
     * Create a new export request.
     * @param \App\Http\Requests\ExportRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function solicit(ExportRequest $request)
    {
        $export = $this->exportService->createExport($request->validated()); 
        return response()->json(['export_id' => $export->id], Response::HTTP_ACCEPTED);
    }

    /**
     * Ask how is my download
     * @param \App\Models\Export $export
     * @return \Illuminate\Http\JsonResponse
     */
    public function consult(Export $export)
    {
        Gate::authorize('view', $export);
        return response()->json($this->exportService->getExportStatus($export));
    }

    /**
     * Download the exported file.
     * @param \App\Models\Export $export
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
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
