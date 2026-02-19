<?php

namespace App\Http\Controllers;

use App\Http\Resources\SourceStatusResource;
use App\Models\SourceStatus;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SourceStatusController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
//        $this->authorize('viewAny', SourceStatus::class);
//
//        return Inertia::render('sourceStatuses/Index', [
//            'sourceStatuses' => SourceStatusResource::collection(SourceStatus::all())
//        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(SourceStatus $sourceStatus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SourceStatus $sourceStatus)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SourceStatus $sourceStatus)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SourceStatus $sourceStatus)
    {
        //
    }
}
