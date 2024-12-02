<?php

namespace Yebor974\FilamentDynMailManager\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasDynMailManagerMailers
{

    public function dynMailManagerMailers(): MorphMany
    {
        return $this->morphMany(
            config('filament-dyn-mail-manager.models.dynMailManagerMailer'),
            'mailable'
        );
    }

}
