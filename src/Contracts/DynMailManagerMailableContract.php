<?php

namespace Yebor974\FilamentDynMailManager\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphMany;

interface DynMailManagerMailableContract
{

    public function dynMailManagerMailers(): MorphMany;

}
