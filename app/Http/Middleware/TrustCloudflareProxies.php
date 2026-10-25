<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TrustCloudflareProxies
{
    /**
     * Handle an incoming request and ensure Cloudflare headers are trusted.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // If request came through Cloudflare, extract and trust the real client IP
        if ($cfIp = $request->header('CF-Connecting-IP')) {
            // Validate that the CF-Connecting-IP is a valid IP address
            if (filter_var($cfIp, FILTER_VALIDATE_IP)) {
                $request->server->set('REMOTE_ADDR', $cfIp);
            }
        }

        // Trust Cloudflare HTTPS scheme
        if ($cfVisitor = $request->header('CF-Visitor')) {
            $visitor = json_decode($cfVisitor, true);
            if (is_array($visitor) && isset($visitor['scheme']) && $visitor['scheme'] === 'https') {
                $request->server->set('HTTPS', 'on');
            }
        } elseif ($request->header('X-Forwarded-Proto') === 'https') {
            $request->server->set('HTTPS', 'on');
        }

        return $next($request);
    }
}
