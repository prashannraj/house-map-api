<?php

namespace Tests\Feature;

use Illuminate\Routing\Route as LaravelRoute;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ApiRouteVersioningTest extends TestCase
{
    public function test_every_application_api_route_is_registered_under_api_v1(): void
    {
        $applicationRoutes = collect(Route::getRoutes())
            ->filter(fn (LaravelRoute $route): bool => str_starts_with($route->uri(), 'api/'));

        $legacyRoutes = $applicationRoutes
            ->filter(fn (LaravelRoute $route): bool => ! str_starts_with($route->uri(), 'api/v1/'))
            ->map(fn (LaravelRoute $route): string => $route->uri())
            ->unique()
            ->values();

        $this->assertSame([], $legacyRoutes->all());
        $this->assertFalse(
            $applicationRoutes
                ->contains(fn (LaravelRoute $route): bool => str_contains($route->uri(), 'api/api/v1')),
        );
    }

    public function test_canonical_application_routes_are_registered_once(): void
    {
        $signatures = collect(Route::getRoutes())
            ->filter(fn (LaravelRoute $route): bool => str_starts_with($route->uri(), 'api/v1/'))
            ->flatMap(function (LaravelRoute $route): array {
                return collect($route->methods())
                    ->reject(fn (string $method): bool => in_array($method, ['HEAD'], true))
                    ->map(fn (string $method): string => $method.' '.$route->uri())
                    ->all();
            });

        $this->assertSame(
            $signatures->count(),
            $signatures->unique()->count(),
            'A canonical API URI and HTTP method must not be registered more than once.',
        );
        $this->assertTrue(Route::has('citizens.index'));
        $this->assertTrue($signatures->contains('GET api/v1/auth/me'));
    }

    public function test_unversioned_property_alias_is_not_registered(): void
    {
        $this->getJson('/api/properties')->assertNotFound();
    }
}
