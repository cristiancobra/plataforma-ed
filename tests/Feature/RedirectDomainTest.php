<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectDomain;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * O domínio do APP_URL (ex.: teste.sciblock.xyz no ambiente de teste) é liberado pelo middleware,
 * e domínios desconhecidos continuam bloqueados.
 */
class RedirectDomainTest extends TestCase
{
    private function handle(string $serverName): Response
    {
        $request = Request::create('/', 'GET', [], [], [], ['SERVER_NAME' => $serverName]);

        return (new RedirectDomain())->handle($request, fn () => new Response('ok'));
    }

    public function test_app_url_domain_is_allowed(): void
    {
        $this->app['env'] = 'staging';
        config(['app.url' => 'https://teste.sciblock.xyz']);

        $this->assertSame('ok', $this->handle('teste.sciblock.xyz')->getContent());
        $this->assertSame('ok', $this->handle('sciblock.xyz')->getContent());
    }

    public function test_unknown_domain_is_blocked(): void
    {
        $this->app['env'] = 'staging';
        config(['app.url' => 'https://teste.sciblock.xyz']);

        $this->expectException(HttpException::class);
        $this->handle('outro.sciblock.xyz');
    }
}
