<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Resolve a safe pagination size from the request query string.
     */
    protected function resolvePerPage(Request $request, int $default = 10): int
    {
        $allowed = [10, 15, 25, 50];
        $requested = (int) $request->query('per_page', $default);

        return in_array($requested, $allowed, true) ? $requested : $default;
    }
}
