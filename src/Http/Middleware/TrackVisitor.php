<?php

declare(strict_types=1);

namespace IgniterLabs\VisitorTracker\Http\Middleware;

use Closure;
use Igniter\Flame\Support\Facades\Igniter;
use IgniterLabs\VisitorTracker\Classes\Tracker;
use IgniterLabs\VisitorTracker\Models\Settings;

class TrackVisitor
{
    public function handle($request, Closure $next)
    {
        if (Igniter::runningInAdmin()) {
            return $next($request);
        }

        if (Settings::isConfigured()) {
            resolve(Tracker::class)->boot();
        }

        return $next($request);
    }
}
