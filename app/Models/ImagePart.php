<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Stevebauman\Purify\Casts\PurifyHtmlOnGet;

class ImagePart extends Pivot
{
    protected function casts(): array
    {
        return [
            'legend' => PurifyHtmlOnGet::class,
        ];
    }
}
