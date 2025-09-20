<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use App\Models\User;
class SetUserLanguage
{
    public function handle($request, Closure $next)
    {

        $user = User::find(1);
        $lang = $user?->language ?? config('app.locale');
        if (in_array($lang, ['id', 'en'])) {
            App::setLocale($lang);
        }

        return $next($request);
    }
  
  /*  public function handle($request, Closure $next)
{
    $response = $next($request);

    $user = User::find(1);
    $lang = $user?->language ?? config('app.locale');

    if (!in_array($lang, ['id', 'en'])) {
        $lang = config('app.locale');
    }

    if (strpos($response->headers->get('Content-Type'), 'text/html') !== false) {
        $content = $response->getContent();

$translatorLang = ($lang === 'id') ? '' : $lang;
$script = <<<EOT
<script src="/js/translate.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const translator = new Translator("$translatorLang", "body", "no-translate");
  });
</script>
EOT;



        // Sisipkan sebelum tag </body>
        $content = str_ireplace('</body>', $script . '</body>', $content);

        $response->setContent($content);
    }

    return $response;
}
*/

    
}
