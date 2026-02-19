<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PartList extends Model
{
    protected $fillable = [
        'position',
    ];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }

    public function partListItems(): HasMany
    {
        return $this->hasMany(PartListItem::class)->orderBy('position');
    }
}
