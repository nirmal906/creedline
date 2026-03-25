<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Carbon\Carbon;

class ApplyCompanyTimezone
{
    /**
     * Handle an incoming request and apply the company's timezone.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response)  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Fetch active company timezone, falling back to app default (UTC) if not set
        $tz = DB::table('companyInformation')
                ->where('status', 1)
                ->value('time_zone') ?: Config::get('app.timezone', 'UTC');

        // Apply the timezone globally
        Config::set('app.timezone', $tz);
        date_default_timezone_set($tz);

        // Optionally set locale for Carbon's human-friendly methods
        Carbon::setLocale(Config::get('app.locale'));

        return $next($request);
    }
}
