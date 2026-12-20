<?php

namespace App\Dictionaries\Api;

/**
 * Public API of the Dictionaries module. Other modules depend only on this interface.
 */
interface DictionariesFacade
{
    public function isSupportedCurrency(string $code): bool;

    /** @return list<string> */
    public function supportedCurrencies(): array;
}
