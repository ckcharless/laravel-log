<?php

namespace App\Http\Middleware;

use App\Jobs\SaveMetricJob;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MetricsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        $response = $next($request);

        $duration = (microtime(true) - $start) * 1000;

        dispatch(new SaveMetricJob([
            'metric' => 'http_request_duration_ms',
            'value'  => round($duration, 2),
            'labels' => [
                'method' => $request->method(),
                'path'   => $request->path(),
                'status' => $response->status(),
                'tenant' => app('tenant')->key ?? 'default',
            ],
        ]));

        return $response;
    }
}
