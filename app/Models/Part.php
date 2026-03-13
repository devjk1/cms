<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Stevebauman\Purify\Casts\PurifyHtmlOnGet;

class Part extends Model
{
    protected $fillable = [
        'part_type_id',
        'position',
        'text',
    ];

    protected function casts(): array
    {
        return [
            'text' => PurifyHtmlOnGet::class,
        ];
    }

    public function partable(): MorphTo
    {
        return $this->morphTo();
    }

    public function partLists(): HasMany
    {
        return $this->hasMany(PartList::class)->orderBy('position');
    }

    public function partType(): BelongsTo
    {
        return $this->belongsTo(PartType::class);
    }

    public function audios(): BelongsToMany
    {
        return $this->belongsToMany(Audio::class)->using(AudioPart::class)
            ->withPivot(['id', 'position'])
            ->orderByPivot('position')
            ->withTimestamps();
    }

    public function pdfs(): BelongsToMany
    {
        return $this->belongsToMany(Pdf::class)->using(PartPdf::class)
            ->withPivot(['id', 'position'])
            ->orderByPivot('position')
            ->withTimestamps();
    }

    public function images(): BelongsToMany
    {
        return $this->belongsToMany(Image::class)->using(ImagePart::class)
            ->withPivot(['id', 'position', 'legend'])
            ->orderByPivot('position')
            ->withTimestamps();
    }

    public function contact(): HasOne
    {
        return $this->hasOne(Contact::class);
    }

    public function partStyles(): BelongsToMany
    {
        return $this->belongsToMany(PartStyle::class);
    }
}
