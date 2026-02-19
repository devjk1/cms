<?php

namespace App\Queries\Search;

use App\Models\Journal;

class SearchJournalsQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Journal::where(
                'name',
                'LIKE',
                "%{$search}%",
            );
        }
        return Journal::query();
    }
}
