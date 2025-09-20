<?php 

namespace App\Http\Middleware;

use Closure;
use App\Models\User;

class GetUser
{
    public function handle($request, Closure $next)
    {
        $data = User::find(1); 
        view()->share('userFullname', $data->fullname);
        view()->share('userProfilePhoto', $data->profile_photo);
        return $next($request);
    }
}
