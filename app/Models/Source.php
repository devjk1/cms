<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Source extends Model
{
    protected $fillable = [
        'name',
        'published_date',
        'conference_date',
        'volume',
        'volume_title',
        'series',
        'series_title',
        'edition',
        'doi',
        'paper_number',
        'patent_number',
        'article_number',
        'report_number',
        'arxiv_number',
        'translator',
        'language',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function citations(): HasMany
    {
        return $this->hasMany(Citation::class);
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class)
            ->withPivot(['position'])
            ->orderByPivot('position')
            ->withTimestamps();
    }

    public function editors(): BelongsToMany
    {
        return $this->belongsToMany(Editor::class)
            ->withPivot(['position'])
            ->orderByPivot('position')
            ->withTimestamps();
    }

    public function sourceType(): BelongsTo
    {
        return $this->belongsTo(SourceType::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function conference(): BelongsTo
    {
        return $this->belongsTo(Conference::class);
    }

    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    public function sourceStatuses(): BelongsToMany
    {
        return $this->belongsToMany(SourceStatus::class)
            ->withTimestamps();
    }
}
