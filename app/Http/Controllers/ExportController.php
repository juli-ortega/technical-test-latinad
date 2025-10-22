<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportRequest;
use App\Http\Services\ExportService;
use App\Models\Export;
use Illuminate\Http\Response;

class ExportController extends Controller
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
}
