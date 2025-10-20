<?php

namespace App\Http\Services;

use App\Models\Display;

class DisplayService
{
    public function getAllDisplays(array $filters = [])
    {
        $query = Display::where('user_id', auth()->id());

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

    public function getDisplay($id)
    {
        $display = Display::where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();
        return $display;
    }

    public function createDisplay(array $data)
    {
        $data['user_id'] = auth()->id();
        return Display::create($data);
    }

    public function updateDisplay($id, array $data)
    {
        $display = $this->getDisplay($id);
        $display->update($data);
        return $display;
    }

    public function deleteDisplay($id)
    {
        $display = Display::findOrFail($id);
        return $display->delete();
    }
}