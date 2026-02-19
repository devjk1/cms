<?php

namespace App\Http\Controllers;

use App\Actions\Editor\UpdateExistingEditorAction;
use App\Http\Requests\UpdateEditorRequest;
use App\Http\Resources\EditorResource;
use App\Models\Editor;
use App\Queries\Search\SearchEditorsQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EditorController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request             $request,
        SearchEditorsQuery  $searchEditorsQuery,
    ): Response
    {
        $this->authorize('viewAny', Editor::class);

        return Inertia::render('editors/Index', [
            'editors' => EditorResource::collection(
                $searchEditorsQuery->execute($request->search)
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
    public function show(Editor $editor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Editor $editor): Response
    {
        $this->authorize('update', $editor);

        return Inertia::render('editors/Edit', [
            'editor' => EditorResource::make($editor),
            'count' => $editor->sources()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateEditorRequest         $request,
        Editor                      $editor,
        UpdateExistingEditorAction  $updateExistingEditorAction,
    ): RedirectResponse
    {
        $this->authorize('update', $editor);

        $updateExistingEditorAction->execute(
            $editor,
            $request['last_name'],
            $request['first_name'],
            $request['middle_name'],
        );

        return to_route('editors.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Editor $editor)
    {
        //
    }
}
