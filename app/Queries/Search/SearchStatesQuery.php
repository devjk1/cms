<?php

namespace App\Queries\Search;


use App\Models\State;

class SearchStatesQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return State::where(
                'states.name',
                'LIKE',
                "%{$search}%"
            );
        }
        return State::query();
    }
}
