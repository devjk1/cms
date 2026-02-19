<?php

namespace App\Queries\Search;

use App\Models\Tag;

class SearchTagsQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Tag::where(
                'name',
                'LIKE',
                "%{$search}%"
            );
        }
        return Tag::query();
    }
}
