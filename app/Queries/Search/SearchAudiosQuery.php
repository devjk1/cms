<?php

namespace App\Queries\Search;

use App\Models\Audio;

class SearchAudiosQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Audio::where(
                'name',
                'LIKE',
                "%{$search}%",
            );
        }
        return Audio::query();
    }
}
