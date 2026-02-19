<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Audio extends Model
{
    protected $fillable = [
        'name',
        'path',
    ];

    public function parts(): BelongsToMany
    {
        return $this->belongsToMany(Part::class)->using(AudioPart::class);
    }
}
