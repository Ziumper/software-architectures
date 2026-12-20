<?php

namespace App\Dictionaries;

use App\Dictionaries\Api\DictionariesFacade;

/** @internal Implementation of the public API; other modules never reference it. */
final class EloquentDictionariesFacade implements DictionariesFacade
{
    public function isSupportedCurrency(string $code): bool
    {
        return Currency::query()->whereKey($code)->where('active', true)->exists();
    }

    public function supportedCurrencies(): array
    {
        return Currency::query()->where('active', true)->orderBy('code')->pluck('code')->all();
    }
}
