<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Citation extends Model
{
    protected $fillable = [
        'position',
        'chapter_title',
        'chapter',
        'section',
        'pp',
        'standard_number',
        'opener',
        'closer',
        'accessed_date',
        'accessed_url',
        'archived_url',
        'accessed_medium',
        'html_element_id',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }
}
