<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class About extends Model
{
    protected $fillable = [
        'name',
    ];

    public function parts(): MorphMany
    {
        return $this->morphMany(Part::class, 'partable')->orderBy('position');
    }
}
