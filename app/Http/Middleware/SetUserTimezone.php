<?php
namespace App\Http\Middleware;
use Closure;
use App\Models\User;
use DateTimeZone;
use Illuminate\Support\Facades\Log;

class SetUserTimezone
{
public function handle($request, Closure $next)
{
$user = User::find(1);
$timezone = $user?->timezone ?? config('app.timezone');
if (in_array($timezone, DateTimeZone::listIdentifiers())) {
date_default_timezone_set($timezone);       
config(['app.timezone' => $timezone]);          
} else {

}

return $next($request);
}
}
