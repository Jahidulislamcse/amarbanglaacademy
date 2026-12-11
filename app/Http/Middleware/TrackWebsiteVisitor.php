<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Models\VisitorLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackWebsiteVisitor
{
    /**
     * Handle an incoming request and record website page visits.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            try {
                $userAgent = $request->userAgent();
                $path = '/' . ltrim($request->path(), '/');
                $userId = Auth::id();

                // Recognize returning registered users via cookie even if currently logged out
                if (!$userId && $request->cookies->has('aba_uid')) {
                    $cookieUserId = (int) $request->cookie('aba_uid');
                    if ($cookieUserId > 0 && User::where('id', $cookieUserId)->exists()) {
                        $userId = $cookieUserId;
                    }
                }

                $ipAddress = $request->ip();
                $sessionId = $request->hasSession() ? $request->session()->getId() : null;

                // Avoid duplicate logs for the same visitor (IP + user) on the same path today;
                // instead refresh visited_at to the latest visit time.
                $existing = VisitorLog::where('ip_address', $ipAddress)
                    ->where('path', mb_substr($path, 0, 255))
                    ->when(
                        $userId,
                        fn ($q) => $q->where('user_id', $userId),
                        fn ($q) => $q->whereNull('user_id')
                    )
                    ->whereDate('visited_at', today())
                    ->latest('visited_at')
                    ->first();

                if ($existing) {
                    $existing->update([
                        'visited_at' => now(),
                        'user_agent' => $userAgent,
                        'device_type' => VisitorLog::detectDeviceType($userAgent),
                        'browser' => VisitorLog::detectBrowser($userAgent),
                        'session_id' => $sessionId ?? $existing->session_id,
                    ]);
                } else {
                    VisitorLog::create([
                        'ip_address' => $ipAddress,
                        'url' => mb_substr($request->fullUrl(), 0, 500),
                        'path' => mb_substr($path, 0, 255),
                        'method' => $request->method(),
                        'user_agent' => $userAgent,
                        'device_type' => VisitorLog::detectDeviceType($userAgent),
                        'browser' => VisitorLog::detectBrowser($userAgent),
                        'referer' => $request->headers->get('referer') ? mb_substr((string) $request->headers->get('referer'), 0, 500) : null,
                        'user_id' => $userId,
                        'session_id' => $sessionId,
                        'visited_at' => now(),
                    ]);
                }

                // Persist lightweight user identifier cookie for 30 days when authenticated
                if (Auth::check() && method_exists($response, 'withCookie')) {
                    $response->withCookie(cookie('aba_uid', (string) Auth::id(), 60 * 24 * 30));
                }
            } catch (\Throwable $e) {
                // Fail silently so visitor logging never interrupts user navigation
            }
        }

        return $response;
    }

    protected function shouldTrack(Request $request, Response $response): bool
    {
        if (!$request->isMethod('GET')) {
            return false;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return false;
        }

        if ($response->getStatusCode() >= 400) {
            return false;
        }

        if ($request->is('admin', 'admin/*', 'api/*', 'storage/*', 'up', '_ignition/*')) {
            return false;
        }

        $path = strtolower($request->path());
        if (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg|webp|woff2?|ttf|map)$/', $path)) {
            return false;
        }

        return true;
    }
}
