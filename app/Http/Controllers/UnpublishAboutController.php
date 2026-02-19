<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UnpublishAboutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, About $about)
    {
        if (! Gate::allows('publish about')) {
            abort(403);
        }

        $about->published_at = null;
        $about->save();

        return to_route('about.show', [
            'about' => $about,
        ]);
    }
}
