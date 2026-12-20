<?php

// The application shell only lists the modules.
return [
    App\Dictionaries\DictionariesServiceProvider::class,
    App\Sales\Infrastructure\SalesServiceProvider::class,
    App\Billing\Infrastructure\BillingServiceProvider::class,
];
