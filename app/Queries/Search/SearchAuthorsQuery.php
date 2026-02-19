<?php

namespace App\Queries\Search;

use App\Models\Author;

class SearchAuthorsQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Author::whereRaw(
                'CONCAT_WS(" ", last_name, first_name, middle_name) LIKE ? ', '%' . $search . '%'
            );
        }
        return Author::query();
    }
}
