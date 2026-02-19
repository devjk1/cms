<?php

namespace App\Http\Controllers;

use App\Actions\Contact\DeleteContactResetPathAction;
use App\Actions\Contact\UpdateContactAction;
use App\Http\Requests\DeleteContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use App\Queries\Search\SearchContactsQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request                 $request,
        SearchContactsQuery     $searchContactsQuery,
    ): Response
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        return Inertia::render('contacts/Index', [
            'contacts' => ContactResource::collection(
                $searchContactsQuery->execute($request->search)
                    ->latest()
                    ->paginate(15)
                    ->withQueryString()
            ),
            'search' => $request->search,
            'allowedMimeTypes' => config('filesystems.allowed_mime_types.images'),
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
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact): Response
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        return Inertia::render('contacts/Edit', [
            'contact'   => ContactResource::make($contact),
            'count'     => $contact->part()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateContactRequest    $request,
        Contact                 $contact,
        UpdateContactAction     $updateContactAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $updateContactAction->execute(
            $contact,
            $request->name,
            $request->title,
            $request->email,
        );

        return to_route('contacts.index')->with('notification', "Contact: {$contact->name} was successfully updated.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        DeleteContactRequest            $request,
        Contact                         $contact,
        DeleteContactResetPathAction    $deleteContactResetPathAction,
    )
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $success = $deleteContactResetPathAction->execute($contact);

        if (! $success) {
            return back()->with('error', 'Delete failed.  Please try again.');
        }

        return to_route('contacts.index')->with('notification', "Contact: {$contact->name} was successfully deleted from storage.");
    }
}
