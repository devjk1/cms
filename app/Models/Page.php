<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = [
        'name',
        'seo',
        'slug',
        'published_at',
    ];
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function parts(): MorphMany
    {
        return $this->morphMany(Part::class, 'partable')->orderBy('position');
    }

    public function citations(): HasMany
    {
        return $this->hasMany(Citation::class);
    }
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->using(PartTag::class)
            ->withPivot('id');
    }

    public static function getSlug(string $pageName, int $pageId = null): string
    {
        $originalSlug = Str::slug($pageName, '-');
        $slug = $originalSlug;
        $count = 1;

        if ($pageId !== null) {
            while (Page::where('slug', $slug)->where('id', '!=', $pageId)->exists()) {
                $count++;
                $slug = $originalSlug . "-{$count}";
            }
        } else {
            while (Page::where('slug', $slug)->exists()) {
                $count++;
                $slug = $originalSlug . "-{$count}";
            }
        }

        return $slug;
    }
}
