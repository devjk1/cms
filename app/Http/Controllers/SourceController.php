<?php

namespace App\Http\Controllers;

use App\Actions\Source\UpdateSourceAction;
use App\Http\Requests\UpdateSourceRequest;
use App\Http\Resources\SourceResource;
use App\Http\Resources\SourceTypeResource;
use App\Models\Source;
use App\Models\SourceType;
use App\Queries\Search\SearchSourcesQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Config;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Inertia\Response;

class SourceController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request             $request,
        SearchSourcesQuery  $searchSourcesQuery,
    ): Response
    {
        $this->authorize('viewAny', Source::class);

        return Inertia::render('sources/Index', [
            'sources' => SourceResource::collection(
                $searchSourcesQuery->execute($request->search)
                    ->with([
                        'authors',
                        'editors',
                        'sourceType',
                        'sourceStatuses',
                        'journal',
                        'publisher',
                        'location.city',
                        'location.state',
                        'location.country',
                        'conference',
                    ])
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
    public function show(Source $source)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Source $source): Response
    {
        $this->authorize('update', $source);

        return Inertia::render('sources/Edit', [
            'source' => SourceResource::make($source->load([
                'authors',
                'editors',
                'sourceType',
                'sourceStatuses',
                'journal',
                'publisher',
                'location.city',
                'location.state',
                'location.country',
                'conference',
            ])),
            'source_types' => SourceTypeResource::collection(
                SourceType::whereIn('id', Config::get('sourceTypes'))->get()
            ),
            'count' => $source->citations()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateSourceRequest $request,
        Source              $source,
        UpdateSourceAction  $updateSourceAction,
    ): RedirectResponse
    {
        $this->authorize('update', $source);

        $updateSourceAction->execute(
            $source,
            $request['source_type_id'],
            $request['authors'],
            $request['editors'],
            $request['journal_id'],
            $request['journal_title'],
            $request['journal_volume'],
            $request['journal_issue_number'],
            $request['publisher_id'],
            $request['publisher'],
            $request['conference_id'],
            $request['conference'],
            $request['conference_volume'],
            $request['conference_issue_number'],
            $request['location_id'],
            $request['location_city_id'],
            $request['location_state_id'],
            $request['location_country_id'],
            $request['location_city'],
            $request['location_state'],
            $request['location_country'],
            $request['source_title'],
            $request['source_volume'],
            $request['source_volume_title'],
            $request['source_series'],
            $request['source_series_title'],
            $request['source_edition'],
            $request['source_doi'],
            $request['published_date'],
            $request['conference_date'],
            $request['source_translator'],
            $request['source_language'],
            $request['source_article_number'],
            $request['source_paper_number'],
            $request['source_patent_number'],
            $request['source_report_number'],
            $request['source_arxiv_number'],
            $request['status_is_masters'],
            $request['status_is_phd'],
            $request['status_is_thesis'],
            $request['status_is_dissertation'],
            $request['status_is_submitted_for_publication'],
            $request['status_is_to_be_published'],
            $request['status_is_early_access'],
            $request['status_is_unpublished'],
            $request['status_is_private_communication'],
        );

        return to_route('sources.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Source $source)
    {
        //
    }
}
