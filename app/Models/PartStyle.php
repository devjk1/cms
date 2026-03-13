<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PartStyle extends Model
{
    public function parts(): BelongsToMany
    {
        return $this->belongsToMany(Part::class);
    }
}
