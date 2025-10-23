<?php

namespace App\Http\Services;

use App\Models\Display;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class DisplayService
{   
    /**
     * Get all displays with optional filters
     * @param array $filters
     * @param int|null $userId
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllDisplays(array $filters = [], ?int $userId = null)
    {
        $query = Display::query();

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if (isset($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        if (isset($filters['type']) && in_array($filters['type'], ['indoor', 'outdoor'])) {
            $query->where('type', $filters['type']);
        }

        $perPage = $filters['perPage'] ?? 15;
        $page = $filters['page'] ?? 1;

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Create a new display
     * @param array $data
     * @return \App\Models\Display
     */
    public function createDisplay(array $data)
    {
        $data['user_id'] = auth()->id();
        if (!empty($data['photo'])) {
            $paths = $this->processAndStoreImage($data['photo']); // Process and store image

            $data['photo_path'] = $paths['photo_path'];
            $data['photo_thumb_path'] = $paths['photo_thumb_path'];
        }

        return Display::create($data);
    }

    /**
     * Update an existing display
     * @param \App\Models\Display $display
     * @param array $data
     * @return \App\Models\Display
     */
    public function updateDisplay(Display $display, array $data)
    {
        if (!empty($data['photo'])) {
            $this->deleteOldPhotos($display);
            $paths = $this->processAndStoreImage($data['photo']);
            $data['photo_path'] = $paths['photo_path'];
            $data['photo_thumb_path'] = $paths['photo_thumb_path'];
        }

        $display->update($data);
        return $display;
    }

    /**
     * Delete a display
     * @param \App\Models\Display $display
     * @return bool|null
     */
    public function deleteDisplay(Display $display)
    {
        return $display->delete();
    }

    /** Delete old photos from storage
     * @param \App\Models\Display $display
     * @return void
     */
    private function deleteOldPhotos(Display $display)
    {
        if ($display->photo_path) {
            $mainPath = str_replace(rtrim(config('app.url'), '/'), '', $display->photo_path);
            $thumbPath = str_replace(rtrim(config('app.url'), '/'), '', $display->photo_thumb_path);

            Storage::disk('public')->delete([
                str_replace('/storage/', '', $mainPath),
                str_replace('/storage/', '', $thumbPath),
            ]);
        }
    }

    /**
     * Process and store uploaded image, returning paths
     * @param \Illuminate\Http\UploadedFile $photo
     * @return array
     */
    private function processAndStoreImage(UploadedFile $photo): array
    {
        $image = Image::read($photo); // Read the uploaded image

        $filename = uniqid('display_') . '.jpg';
        $thumbFilename = 'thumb_' . $filename;

        Storage::disk('public')->put("displays/{$filename}", $image->toJpeg(90)->toString()); // Store main image

        $image->scaleDown(width: 400);
        Storage::disk('public')->put("displays/{$thumbFilename}", $image->toJpeg(85)->toString()); // Store thumbnail

        $photoPath = Storage::url("displays/{$filename}");
        $thumbPath = Storage::url("displays/{$thumbFilename}");

        $appUrl = rtrim(config('app.url'), '/'); // Get application URL

        return [
            'photo_path' => "{$appUrl}{$photoPath}",
            'photo_thumb_path' => "{$appUrl}{$thumbPath}",
        ];
    }

}