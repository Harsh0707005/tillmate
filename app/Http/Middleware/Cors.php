<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class Cors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Workaround: If Authorization header is missing from request but exists in $_SERVER, add it
        // This handles cases where nginx/proxy strips the header
        $hadAuthHeader = $request->hasHeader('Authorization') || $request->hasHeader('authorization');
        
        if (!$hadAuthHeader && $request->is('api/*')) {
            $foundIn = null;
            $authValue = null;
            
            // Try multiple methods to get Authorization header
            // Method 1: Check $_SERVER['HTTP_AUTHORIZATION'] (standard)
            if (isset($_SERVER['HTTP_AUTHORIZATION']) && !empty($_SERVER['HTTP_AUTHORIZATION'])) {
                $authValue = $_SERVER['HTTP_AUTHORIZATION'];
                $foundIn = 'HTTP_AUTHORIZATION';
            }
            // Method 2: Check $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] (Apache redirect)
            elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION']) && !empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
                $authValue = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
                $foundIn = 'REDIRECT_HTTP_AUTHORIZATION';
            }
            // Method 3: Check environment variable set by .htaccess RewriteRule
            elseif (isset($_ENV['HTTP_AUTHORIZATION']) && !empty($_ENV['HTTP_AUTHORIZATION'])) {
                $authValue = $_ENV['HTTP_AUTHORIZATION'];
                $foundIn = 'ENV[HTTP_AUTHORIZATION]';
            }
            // Method 4: Use apache_request_headers() if available
            elseif (function_exists('apache_request_headers')) {
                $apacheHeaders = apache_request_headers();
                if (isset($apacheHeaders['Authorization']) && !empty($apacheHeaders['Authorization'])) {
                    $authValue = $apacheHeaders['Authorization'];
                    $foundIn = 'apache_request_headers[Authorization]';
                } elseif (isset($apacheHeaders['authorization']) && !empty($apacheHeaders['authorization'])) {
                    $authValue = $apacheHeaders['authorization'];
                    $foundIn = 'apache_request_headers[authorization]';
                }
            }
            
            // If found, set it on the request
            if ($authValue) {
                $request->headers->set('Authorization', $authValue);
            }
            
            if ($authValue) {
                Log::info('[MIDDLEWARE] Cors: Found Authorization header in $_SERVER', [
                    'path' => $request->path(),
                    'found_in' => $foundIn,
                    'header_preview' => substr($authValue, 0, 30) . '...',
                ]);
            } else {
                Log::warning('[MIDDLEWARE] Cors: Authorization header not found anywhere', [
                    'path' => $request->path(),
                    'url' => $request->fullUrl(),
                    'has_header_Authorization' => $request->hasHeader('Authorization'),
                    'has_header_authorization' => $request->hasHeader('authorization'),
                    'server_keys' => array_keys(array_filter($_SERVER, function($key) {
                        return stripos($key, 'AUTH') !== false;
                    }, ARRAY_FILTER_USE_KEY)),
                ]);
            }
        }

        $headers = [
            'Access-Control-Allow-Origin'      => '*',
            'Access-Control-Allow-Methods'     => 'POST, GET, OPTIONS, PUT, DELETE',
            'Access-Control-Allow-Credentials' => 'true',
            'Access-Control-Max-Age'           => '86400',
            'Access-Control-Allow-Headers'     => 'Content-Type, Authorization, X-Requested-With, X-CSRF-TOKEN, X-Auth-Token, Origin, Accept'
        ];

        if ($request->isMethod('OPTIONS')) {
            return response()->json('{"method":"OPTIONS"}', 200, $headers);
        }

        $response = $next($request);
        
        foreach($headers as $key => $value) {
            $response->headers->set($key, $value);
        }

        return $response;
    }
}
