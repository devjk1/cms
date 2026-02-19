<?php

namespace App\Http\Controllers;

use App\Actions\Journal\UpdateExistingJournalAction;
use App\Http\Requests\UpdateJournalRequest;
use App\Http\Resources\JournalResource;
use App\Models\Journal;
use App\Queries\Search\SearchJournalsQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JournalController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request                 $request,
        SearchJournalsQuery     $searchJournalsQuery,
    ): Response
    {
        $this->authorize('viewAny', Journal::class);

        return Inertia::render('journals/Index', [
            'journals' => JournalResource::collection(
                $searchJournalsQuery->execute($request->search)
                    ->latest()
                    ->paginate(15)
                    ->withQueryString()
            ),
            'search' => $request->search,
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
    public function show(Journal $journal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Journal $journal): Response
    {
        $this->authorize('update', $journal);

        return Inertia::render('journals/Edit', [
            'journal' => JournalResource::make($journal),
            'count' => $journal->sources()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateJournalRequest        $request,
        Journal                     $journal,
        UpdateExistingJournalAction $updateExistingJournalAction,
    ): RedirectResponse
    {
        $this->authorize('update', $journal);

        $updateExistingJournalAction->execute(
            $journal,
            $request['name'],
            $request['volume'],
            $request['issue_number'],
        );

        return to_route('journals.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Journal $journal)
    {
        //
    }
}
