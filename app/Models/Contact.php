<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'title',
        'email',
        'path',
    ];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }
}
