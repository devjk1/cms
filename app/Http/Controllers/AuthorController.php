<?php

namespace App\Http\Controllers;

use App\Actions\Author\UpdateExistingAuthorAction;
use App\Http\Requests\UpdateAuthorRequest;
use App\Http\Resources\AuthorResource;
use App\Models\Author;
use App\Queries\Search\SearchAuthorsQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuthorController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request             $request,
        SearchAuthorsQuery  $searchAuthorsQuery,
    ): Response
    {
        $this->authorize('viewAny', Author::class);

        return Inertia::render('authors/Index', [
            'authors' => AuthorResource::collection(
                $searchAuthorsQuery->execute($request->search)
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
    public function show(Author $author)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Author $author): Response
    {
        $this->authorize('update', $author);

        return Inertia::render('authors/Edit', [
            'author' => AuthorResource::make($author),
            'count' => $author->sources()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateAuthorRequest         $request,
        Author                      $author,
        UpdateExistingAuthorAction  $updateExistingAuthorAction,
    ): RedirectResponse
    {
        $this->authorize('update', $author);

        $updateExistingAuthorAction->execute(
            $author,
            $request['last_name'],
            $request['first_name'],
            $request['middle_name'],
        );

        return to_route('authors.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        //
    }
}
