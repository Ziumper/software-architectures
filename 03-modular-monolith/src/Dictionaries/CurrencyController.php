<?php

namespace App\Dictionaries;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Plain CRUD controller, no layers: this module does not need them. */
final class CurrencyController
{
    public function index(): JsonResponse
    {
        return new JsonResponse(Currency::query()->orderBy('code')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'size:3', 'uppercase', 'unique:dictionaries_currencies,code'],
            'name' => ['required', 'string', 'max:50'],
            'active' => ['boolean'],
        ]);

        return new JsonResponse(Currency::query()->create($data), 201);
    }

    public function update(Request $request, Currency $currency): JsonResponse
    {
        $currency->update($request->validate([
            'name' => ['sometimes', 'string', 'max:50'],
            'active' => ['sometimes', 'boolean'],
        ]));

        return new JsonResponse($currency);
    }
}
