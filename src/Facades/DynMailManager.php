<?php

namespace Yebor974\FilamentDynMailManager\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Yebor974\FilamentDynMailManager\DynMailManager
 */
class DynMailManager extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \Yebor974\FilamentDynMailManager\DynMailManager::class;
    }
}
