<?php

namespace App\Jobs;

use App\Models\Export;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class CleanExpiredExports implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Clean the expired csv.
     * @return void
     */
    public function handle()
    {
        Export::where('expires_at', '<', now())
            ->chunk(100, function ($exports) {
                foreach ($exports as $export) {
                    if ($export->path) {
                        Storage::delete($export->path);
                    }
                    $export->delete();
                }
            });
    }
}
