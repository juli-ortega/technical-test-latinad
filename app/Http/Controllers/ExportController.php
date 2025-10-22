<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportRequest;
use App\Http\Services\ExportService;
use App\Models\Export;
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
        return response()->json($this->exportService->getExportStatus($export));
    }

    public function download(Export $export)
    {
        if ($export->user_id !== auth()->id()) {
                abort(403, 'No autorizado para descargar este archivo');
            

            if ($export->status !== 'ready' || !$export->path) {
                abort(404, 'Archivo no disponible');
            }

            if ($export->expires_at->isPast()) {
                abort(403, 'El enlace de descarga ha expirado');
            }


            return Storage::disk('public')->download($export->path, 'displays-export.csv', [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename=displays-export.csv'
            ]);
        }
    }
}
