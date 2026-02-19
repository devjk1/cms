<?php

namespace App\Queries\Search;

use App\Models\Pdf;

class SearchPdfsQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Pdf::where(
                'name',
                'LIKE',
                "%{$search}%",
            );
        }
        return Pdf::query();
    }
}
