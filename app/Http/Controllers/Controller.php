<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

abstract class Controller
{
    use AuthorizesRequests;

    /**
     * Ambil parameter filter dari query string. Hanya nilai skalar yang diterima
     * (input array seperti ?search[]=x diabaikan) dan dipangkas maksimal 100 karakter.
     *
     * @param  list<string>  $keys
     * @return array<string, string|null>
     */
    protected function filters(Request $request, array $keys): array
    {
        $filters = [];

        foreach ($keys as $key) {
            $value = $request->query($key);
            $filters[$key] = is_scalar($value) && trim((string) $value) !== ''
                ? mb_substr(trim((string) $value), 0, 100)
                : null;
        }

        return $filters;
    }
}
