<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Image extends Model
{
    protected $fillable = [
        'name',
        'path',
        'alt',
    ];

    public function parts(): BelongsToMany
    {
        return $this->belongsToMany(Part::class)->using(ImagePart::class);
    }
}
