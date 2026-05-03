<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;


class IsAdmin
{

    public function handle(Request $request, Closure $next)
    {
        
        $user = $request->user();

        if ($user && $user->role === 'admin') {
            return $next($request); // ✅ أدمن، تفضل
        }

        return response()->json(['message' => 'غير مصرح لك'], 403); // ❌ ارجع
    }
}
