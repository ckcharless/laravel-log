<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use App\Jobs\SaveHttpAuditJob;

class HttpAuditMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);
        $requestId = (string) Str::uuid();

        $response = $next($request);
        $duration = (microtime(true) - $start) * 1000;

        if ($response->status() < 400) {
            return $response;
        }

        dispatch(new SaveHttpAuditJob([
            'request_id'  => $requestId,
            'method'      => $request->method(),
            'path'        => $request->path(),
            'query'       => $request->query(),
            'request'     => $this->safeRequest($request),
            'status'      => $response->status(),
            'response'    => $this->safeResponse($response),
            'duration_ms' => round($duration, 2),
            'client_ip'   => $request->ip(),
            'server_ip'   => $request->server('SERVER_ADDR'),
            'server_name' => gethostname(),
            'tenant_id'   => app('tenant')->key ?? null,
            'created_at'  => now(),
        ]));

        return $response;
    }

    private function safeRequest($request): ?array
    {
        if (! $request->isJson()) {
            return null;
        }

        return collect($request->all())->except([
            'password',
            'token',
            'access_token',
            'refresh_token',
            'authorization',
        ])->toArray();
    }

    private function safeResponse($response): ?array
    {
        return json_decode($response->getContent(), true);
    }
}
