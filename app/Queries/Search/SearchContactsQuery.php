<?php

namespace App\Queries\Search;

use App\Models\Contact;

class SearchContactsQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Contact::where(
                'name',
                'LIKE',
                "%{$search}%",
            );
        }
        return Contact::query();
    }
}
