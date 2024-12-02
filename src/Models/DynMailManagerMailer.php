<?php

namespace Yebor974\FilamentDynMailManager\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class DynMailManagerMailer extends Model
{

    use HasSlug;

    protected $fillable = [
        'name',
        'mailer',
        'config'
    ];

    protected $casts = [
        'config' => 'array'
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(['mailer', 'name'])
            ->preventOverwrite()
            ->saveSlugsTo('slug');
    }

    public function mailable(): MorphTo
    {
        return $this->morphTo();
    }
}
