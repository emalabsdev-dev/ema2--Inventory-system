<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class OpenApiRouteParityTest extends TestCase
{
    public function test_openapi_documents_all_application_api_routes_without_orphans(): void
    {
        $routes = json_decode((string) shell_exec('php artisan route:list --json'), true, flags: JSON_THROW_ON_ERROR);
        $docs = json_decode((string) file_get_contents(storage_path('api-docs/api-docs.json')), true, flags: JSON_THROW_ON_ERROR);

        $realRoutes = [];
        foreach ($routes as $route) {
            $uri = '/'.ltrim((string) $route['uri'], '/');

            if (! str_starts_with($uri, '/api') || in_array($uri, ['/api/documentation', '/api/oauth2-callback'], true)) {
                continue;
            }

            foreach (explode('|', (string) $route['method']) as $method) {
                if ($method !== 'HEAD') {
                    $realRoutes[strtoupper($method).' '.$uri] = true;
                }
            }
        }

        $documentedRoutes = [];
        foreach (($docs['paths'] ?? []) as $path => $operations) {
            foreach ($operations as $method => $_operation) {
                $documentedRoutes[strtoupper((string) $method).' '.$path] = true;
            }
        }

        $this->assertSame([], array_keys(array_diff_key($realRoutes, $documentedRoutes)), 'OpenAPI routes missing from docs.');
        $this->assertSame([], array_keys(array_diff_key($documentedRoutes, $realRoutes)), 'OpenAPI documents routes that are not registered.');
    }
}
