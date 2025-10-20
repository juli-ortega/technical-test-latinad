<?php

namespace App\Http\Services;

use App\Models\Display;

class DisplayService
{
    public function getAllDisplays()
    {
        return Display::where('user_id', auth()->id())->get();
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