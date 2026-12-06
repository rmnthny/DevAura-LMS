<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffAppIsAvailable
{
    public function handle(Request $request, Closure $next): Response
    {
        // Confirm the main staff server is up before letting visitors log attendance on the kiosk.
        // Pause public attendance if the main staff app is unreachable.
        $appUrl = parse_url(config('app.url'));
        $appPort = $appUrl['port'] ?? (($appUrl['scheme'] ?? 'http') === 'https' ? 443 : 80);
        $appHost = $appUrl['host'] ?? '';
        $requestHost = $request->getHost();

        // Skip the self-HTTP check when both staff and kiosk share the same local port
        // (avoids deadlocking single-threaded `php artisan serve` on Windows).
        if (
            ! app()->runningUnitTests()
            && $appPort === (int) $request->getPort()
            && in_array($appHost, ['localhost', '127.0.0.1', '[::1]'], true)
            && ($requestHost === $appHost || str_ends_with($requestHost, '.localhost'))
        ) {
            return $next($request);
        }

        $healthUrl = rtrim(config('app.url'), '/').'/up';

        try {
            $available = Http::connectTimeout(1)->timeout(2)->withoutRedirecting()->get($healthUrl)->ok();
        } catch (ConnectionException) {
            $available = false;
        }

        if ($available) {
            return $next($request);
        }

        return $request->expectsJson()
            ? response()->json(['message' => 'Public attendance is temporarily unavailable.'], 503)
            : response()->view('attendance.kiosk', ['unavailable' => true], 503);
    }
}
