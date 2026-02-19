<?php

namespace App\Queries\Search;

use App\Models\Image;

class SearchImagesQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Image::where(
                'name',
                'LIKE',
                "%{$search}%",
            );
        }
        return Image::query();
    }
}
