<?php

namespace App\Http\Controllers;

use App\Http\Requests\DisplayRequest;
use App\Http\Services\DisplayService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DisplayController
{
    protected $displayService;

    public function __construct(DisplayService $displayService)
    {
        $this->displayService = $displayService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $displays = $this->displayService->getAllDisplays($request->all());
        return response()->json($displays);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DisplayRequest $request)
    {
        $display = $this->displayService->createDisplay($request->validated());
        return response()->json($display, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $display = $this->displayService->getDisplay($id);
        return response()->json($display);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DisplayRequest $request, string $id)
    {
        $display = $this->displayService->updateDisplay($id, $request->validated());
        return response()->json($display);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->displayService->deleteDisplay($id);
        return response()->json("Eliminado correctamente!", Response::HTTP_ACCEPTED);
    }
}
