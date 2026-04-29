<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\View\View;

class CityController extends Controller
{
    public function index(): View
    {
        return view('cities.index', [
            /**
             * Uses `query()` to explicitly start a fresh Eloquent query builder instance before chaining clauses.
             *
             * Why prefer `City::query()->orderBy(...)->paginate(...)` over `City::orderBy(...)->paginate(...)`?
             * - Clarity: makes it explicit that a query builder is being created and then configured.
             * - Consistency: useful when standardizing style across repositories and more complex query chains.
             * - Extensibility: easier to prepend conditional clauses/scopes in a predictable way.
             * - Tooling/readability: can be clearer to static analyzers and readers in larger codebases.
             *
             * Functionally, in this simple case, both forms produce the same result.
             */
            'cities' => City::query()->orderBy('name')->paginate(10),
        ]);
    }
}