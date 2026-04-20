<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التأكد من أن المستخدم مسجل دخول وأن دوره هو 'admin'
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // إذا لم يكن مشرفاً، يتم توجيهه للوحة التحكم العادية مع رسالة خطأ
        return redirect('/dashboard')->with('error', 'غير مسموح لك بالدخول لهذه الصفحة.');
    }
}

