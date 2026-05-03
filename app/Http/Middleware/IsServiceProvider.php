<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsServiceProvider
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->role === 'service_provider') {
            return $next($request);
        }

        return redirect('/')->with('error', 'غير مصرح لك بهذه العملية. فقط مزودو الخدمات يمكنهم إنشاء أو تعديل الخدمات والأقسام.');
    }
}
