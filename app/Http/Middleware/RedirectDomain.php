<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Page;

class RedirectDomain {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        if (app()->environment('local')) {
            return $next($request);
        }

        $domain = $request->server('SERVER_NAME');

        // domínio da própria plataforma (sciblock.xyz em produção, teste.sciblock.xyz no ambiente de teste)
        $appDomain = parse_url(config('app.url'), PHP_URL_HOST);

        if ($domain == 'sciblock.xyz' OR $domain == $appDomain OR $domain == '127.0.0.1') {
            return $next($request);
        }

        $allowedDomains = Page::allowedDomains();

        if (in_array($domain, $allowedDomains)) {
            $page = Page::where('url', $domain)
                    ->where('slug', 'home')
                    ->first();

            if ($page == null) {
                abort(404, "Você não possui landing page com SLUG 'HOME' configurada com este domínio");
            } else {
                return redirect()->route('page.public', ['page' => $page]);
            }
        } else {
            abort(403, 'Domínio não autorizado');
        }
    }

}
