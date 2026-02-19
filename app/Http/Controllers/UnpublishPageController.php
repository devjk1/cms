<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UnpublishPageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Page $page): RedirectResponse
    {
        if (! Gate::allows('unpublish-page', $page)) {
            abort(403);
        }

        $page->published_at = null;
        $page->save();

        return to_route('pages.show', [
            'page' => $page,
        ]);
    }
}
