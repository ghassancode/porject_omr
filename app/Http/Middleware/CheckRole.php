<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // التحقق من تسجيل الدخول
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $user = auth()->user();
        
        // التحقق إذا كان المستخدم لديه أي من الأدوار المطلوبة
        foreach ($roles as $role) {
            switch ($role) {
                case 'admin':
                    if ($user->isAdmin()) {
                        return $next($request);
                    }
                    break;
                    
                case 'editor':
                    if ($user->isEditor()) {
                        return $next($request);
                    }
                    break;
                    
                case 'user':
                    // إذا كان دور المستخدم هو user
                    if ($user->role === 'user') {
                        return $next($request);
                    }
                    break;
            }
        }
        
        // إذا لم يكن لديه الصلاحية
        abort(403, 'غير مصرح بالوصول');
    }
}
