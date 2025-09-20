<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureTokenIsValid;
 use App\Http\Middleware\SetUserTimezone;
use App\Http\Middleware\SetUserLanguage;
use App\Http\Middleware\GetUser;

return Application::configure(basePath: dirname(__DIR__))
->withRouting(
web: __DIR__.'/../routes/web.php',
commands: __DIR__.'/../routes/console.php',
health: '/up',
api: __DIR__.'/../routes/api.php',
) ->withMiddleware(function (Middleware $middleware) {
$middleware->append(SetUserTimezone::class);
 $middleware->append(SetUserLanguage::class);
 $middleware->append(GetUser::class);
 
   })
->withExceptions(function (Exceptions $exceptions): void {
/*$exceptions->render(function (Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException $e, Illuminate\Http\Request $request) {
if ($request->is('api/*')) {
return response()->json([
'status' => false,
'message' => 'Metode HTTP tidak diizinkan untuk endpoint ini.'
], 405);
}
});
$exceptions->render(function (Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Illuminate\Http\Request $request) {
if ($request->is('api/*')) {
return response()->json([
'status' => false,
'message' => 'Endpoint tidak ditemukan.'
], 404);
}
});*/

})
->create();

