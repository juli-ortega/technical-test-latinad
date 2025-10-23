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

            $filename = 'exports/' . uniqid('export_') . '.csv';
            $handle = fopen(Storage::disk('public')->path($filename), 'w');

            // Write headers
            fputcsv($handle, ['Id', 'Name', 'Description', 'Price_per_day', 'Type', 'Resolution_height', 'Resolution_width']);

            // Process in chunks of 1000
            $displays = $displayService->getAllDisplays($this->export->filters, $this->export->user_id);

            $displays->chunk(1000)->each(function ($chunk) use ($handle) {
                foreach ($chunk as $display) {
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
            });

            fclose($handle);

            $this->export->update([
                'status' => 'ready',
                'path' => $filename,
            ]);
        } catch (\Exception $e) {
            if (isset($handle)) {
                fclose($handle);
            }
            $this->export->update([
                'status' => 'failed',
                'error' => $e->getMessage()
            ]);
        }
    }
}
