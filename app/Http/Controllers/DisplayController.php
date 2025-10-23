<?php

namespace App\Http\Controllers;

use App\Http\Requests\DisplayRequest;
use App\Http\Services\DisplayService;
use App\Models\Display;
use Gate;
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
     * Get all displays
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $displays = $this->displayService->getAllDisplays($request->all());
        return response()->json($displays);
    }

    /**
     * Create a new display
     * @param \App\Http\Requests\DisplayRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(DisplayRequest $request)
    {
        $display = $this->displayService->createDisplay($request->validated());
        return response()->json($display, Response::HTTP_CREATED);
    }

    /**
     * Get a only one display
     * @param \App\Models\Display $display
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Display $display)
    {
        Gate::authorize('view', $display);
        return response()->json($display);
    }

    /**
     * Update the display with the given data
     * @param \App\Http\Requests\DisplayRequest $request
     * @param \App\Models\Display $display
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(DisplayRequest $request, Display $display)
    {
        Gate::authorize('update', $display);
        $display = $this->displayService->updateDisplay($display, $request->validated());
        return response()->json($display);
    }
    /**
     * Delete the specified display
     * @param \App\Models\Display $display
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Display $display)
    {
        Gate::authorize('delete', $display);
        $this->displayService->deleteDisplay($display);
        return response()->json(['message' => 'Eliminado correctamente'], Response::HTTP_ACCEPTED);
    }
}
