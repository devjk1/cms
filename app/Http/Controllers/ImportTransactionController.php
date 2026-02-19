<?php

namespace App\Http\Controllers;

use App\Http\Resources\ImportTransactionResource;
use App\Models\ImportTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class ImportTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (! Gate::allows('import db')) {
            abort(403);
        }

        return Inertia::render('importTransactions/Index', [
            'importTransactions' => ImportTransactionResource::collection(ImportTransaction::latest()->paginate(15)),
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ImportTransaction $importTransaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ImportTransaction $importTransaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ImportTransaction $importTransaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ImportTransaction $importTransaction)
    {
        //
    }
}
