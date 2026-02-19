<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stevebauman\Purify\Casts\PurifyHtmlOnGet;

class PartListItem extends Model
{
    protected $fillable = [
        'position',
        'text',
    ];

    protected function casts(): array
    {
        return [
            'text' => PurifyHtmlOnGet::class,
        ];
    }

    public function partList(): BelongsTo
    {
        return $this->belongsTo(PartList::class);
    }
}
