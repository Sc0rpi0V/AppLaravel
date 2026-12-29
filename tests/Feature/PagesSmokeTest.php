<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Ouvre chaque page GET sans paramètre avec chaque profil et vérifie qu'aucune ne renvoie d'erreur serveur.
 */
class PagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public static function profiles(): array
    {
        return [
            'visiteur' => [null],
            'client' => ['client@example.com'],
            'admin' => ['admin@example.com'],
        ];
    }

    #[DataProvider('profiles')]
    public function test_every_page_renders_without_server_error(?string $email): void
    {
        if ($email) {
            $this->actingAs(User::where('email', $email)->firstOrFail());
        }

        $uris = collect(app('router')->getRoutes()->getRoutes())
            ->filter(fn (Route $route) => in_array('GET', $route->methods()))
            ->reject(fn (Route $route) => str_contains($route->uri(), '{'))
            ->reject(fn (Route $route) => str_starts_with($route->uri(), '_') || str_starts_with($route->uri(), 'api/') || str_starts_with($route->uri(), 'storage/') || $route->uri() === 'up')
            ->reject(fn (Route $route) => in_array($route->uri(), ['logout']))
            ->map(fn (Route $route) => '/'.ltrim($route->uri(), '/'))
            ->unique();

        $failures = [];

        foreach ($uris as $uri) {
            $status = $this->get($uri)->getStatusCode();

            if ($status >= 500) {
                $failures[] = "$uri → $status";
            }
        }

        $this->assertSame([], $failures, 'Pages en erreur : '.implode(', ', $failures));
    }
}
