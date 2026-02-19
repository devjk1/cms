<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCsvRequest;
use App\Http\Requests\UpdateCsvRequest;
use App\Http\Resources\CsvResource;
use App\Models\Csv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CsvController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        if (! Gate::allows('export db')) {
            abort(403);
        }

        return Inertia::render('csvs/Index', [
            'csvs' => CsvResource::collection(Csv::latest()->paginate(15)),
        ]);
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
    public function store(StoreCsvRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Csv $csv)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Csv $csv)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCsvRequest $request, Csv $csv)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Csv $csv)
    {
        //
    }
}
