<?php

namespace App\Queries\Search;

use App\Models\Editor;

class SearchEditorsQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Editor::whereRaw(
                'CONCAT_WS(" ", last_name, first_name, middle_name) LIKE ? ', '%' . $search . '%'
            );
        }
        return Editor::query();
    }
}
