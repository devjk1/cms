<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SourceStatus extends Model
{
    protected $fillable = [
        'name',
    ];

    public function sources(): BelongsToMany
    {
        return $this->belongsToMany(Source::class)
            ->withTimestamps();
    }
}
