<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conference extends Model
{
    protected $fillable = [
        'name',
        'volume',
        'issue_number',
    ];

    public function sources(): HasMany
    {
        return $this->hasMany(Source::class);
    }
}
