<?php

namespace App\Jobs;

use App\Models\Display;
use App\Models\Export;
use App\Http\Services\DisplayService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ProcessExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Export $export)
    {
    }

    public function handle(DisplayService $displayService)
    {
        try {
            $this->export->update(['status' => 'processing']);

            $displays = $displayService->getAllDisplays($this->export->filters, $this->export->user_id);

            $csv = $this->generateCsv($displays->items());

            $filename = 'exports/' . uniqid('export_') . '.csv';
            Storage::disk('public')->put( $filename , $csv); 

            $this->export->update([
                'status' => 'ready',
                'path' => $filename,
            ]);
        } catch (\Exception $e) {
            $this->export->update([
                'status' => 'failed',
                'error' => $e->getMessage()
            ]);
        }
    }

    private function generateCsv(array $displays): string
    {
        $handle = fopen('php://temp', 'r+');

        // Headers
        fputcsv($handle, ['Id', 'Name', 'Description', 'Price_per_day', 'Type', 'Resolution_height', 'Resolution_width']);

        // Data
        foreach ($displays as $display) {
            fputcsv($handle, [
                $display->id,
                $display->name,
                $display->description,
                $display->price_per_day,
                $display->type,
                $display->resolution_height,
                $display->resolution_width,
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }
}
