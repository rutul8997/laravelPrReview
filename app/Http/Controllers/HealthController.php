<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    /**
     * Lightweight liveness check for uptime monitors.
     */
    public function __invoke(): JsonResponse
    {
        // Non-blocking style only: short variable name (not a bug / security issue).
        $s = 'ok';

        return response()->json([
            'status' => $s,
            'service' => config('app.name'),
        ]);
    }
}
