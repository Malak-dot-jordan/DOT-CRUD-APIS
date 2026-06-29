<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
class LoadUserNotifications
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // استثناء الادمن
        if (Auth::check() && Auth::user()->role != 'admin') {

            // جلب كل الإيفينتس الموافق عليها
            $eventsForNotifications = Event::where('status', 'approved')
                ->whereHas('user', function($q){
                    $q->where('role', '!=', 'admin');
                })
                ->orderBy('event_time', 'desc')
                ->get();

            // مشاركتها مع كل view
            View::share('eventsForNotifications', $eventsForNotifications);
        }

        return $next($request);
    }
}
