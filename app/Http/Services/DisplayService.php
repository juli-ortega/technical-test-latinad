<?php

namespace App\Http\Services;

use App\Models\Display;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class DisplayService
{
    public static function getAllDisplays(array $filters = [], ?int $userId = null)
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


    public function createDisplay(array $data)
    {
        $data['user_id'] = auth()->id();
        if (!empty($data['photo'])) {
            $paths = $this->processAndStoreImage($data['photo']);

            $data['photo_path'] = $paths['photo_path'];
            $data['photo_thumb_path'] = $paths['photo_thumb_path'];
        }

        return Display::create($data);
    }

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

    public function deleteDisplay(Display $display)
    {
        return $display->delete();
    }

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

    private function processAndStoreImage(UploadedFile $photo): array
    {
        $image = Image::read($photo);

        $filename = uniqid('display_') . '.jpg';
        $thumbFilename = 'thumb_' . $filename;

        Storage::disk('public')->put("displays/{$filename}", $image->toJpeg(90)->toString());

        $image->scaleDown(width: 400);
        Storage::disk('public')->put("displays/{$thumbFilename}", $image->toJpeg(85)->toString());

        $photoPath = Storage::url("displays/{$filename}");
        $thumbPath = Storage::url("displays/{$thumbFilename}");

        $appUrl = rtrim(config('app.url'), '/');

        return [
            'photo_path' => "{$appUrl}{$photoPath}",
            'photo_thumb_path' => "{$appUrl}{$thumbPath}",
        ];
    }

}