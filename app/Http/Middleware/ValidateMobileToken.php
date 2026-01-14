<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\GeneralSetting;
use App\Models\MobileToken;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ValidateMobileToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->query('token');
        
        Log::info('[MIDDLEWARE] ValidateMobileToken: Checking token', [
            'url' => $request->fullUrl(),
            'path' => $request->path(),
            'token_present' => $token ? 'yes' : 'no',
            'token_preview' => $token ? substr($token, 0, 10) . '...' : 'none',
            'ip' => $request->ip(),
        ]);
    
        if (!$token) {
            Log::warning('[MIDDLEWARE] ValidateMobileToken: Token missing', [
                'url' => $request->fullUrl(),
                'query_params' => $request->query(),
            ]);
            return response()->json([
                'success'=>false,
                'message' => 'Token missing',
                'invalid_token' => true,
                ], 401);
        }
    
        $activeTokens = MobileToken::where('is_active', true)->get();
        
        Log::info('[MIDDLEWARE] ValidateMobileToken: Checking against stored tokens', [
            'active_tokens_count' => $activeTokens->count(),
        ]);
    
        $matched = false;
        $matchedTokenId = null;
    
        foreach ($activeTokens as $storedToken) {
            if (Hash::check($token, $storedToken->token)) {
                $matched = true;
                $matchedTokenId = $storedToken->id;
                
                // Update last_active timestamp
                $storedToken->update([
                    'last_active' => now(),
                    'ip' => $request->ip(),
                ]);
                
                Log::info('[MIDDLEWARE] ValidateMobileToken: Token matched', [
                    'token_id' => $storedToken->id,
                    'token_name' => $storedToken->name,
                ]);
                break;
            }
        }
    
        if (!$matched) {
            Log::error('[MIDDLEWARE] ValidateMobileToken: Invalid token', [
                'token_preview' => substr($token, 0, 10) . '...',
                'active_tokens_count' => $activeTokens->count(),
            ]);
            return response()->json(['success' => false ,'message' => 'Invalid token','invalid_token' => true,], 401);
        }
    
        Log::info('[MIDDLEWARE] ValidateMobileToken: Token validated successfully', [
            'token_id' => $matchedTokenId,
        ]);
    
        return $next($request);
    }

}
