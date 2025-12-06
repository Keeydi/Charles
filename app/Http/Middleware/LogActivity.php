<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip logging for certain routes
        $skipRoutes = [
            'livewire',
            '_debugbar',
            'horizon',
            'telescope',
            'tinker',
        ];

        $shouldSkip = false;
        foreach ($skipRoutes as $route) {
            if (str_contains($request->path(), $route)) {
                $shouldSkip = true;
                break;
            }
        }

        // Skip GET requests to static assets
        if ($request->isMethod('GET') && (
            $request->is('css/*') ||
            $request->is('js/*') ||
            $request->is('images/*') ||
            $request->is('storage/*') ||
            $request->is('favicon.ico') ||
            $request->is('build/*') ||
            $request->is('fonts/*')
        )) {
            $shouldSkip = true;
        }

        // Skip Livewire update requests (they're too frequent)
        if ($request->header('X-Livewire') || $request->header('X-Inertia') || $request->header('X-Livewire-Request')) {
            $shouldSkip = true;
        }

        // Only log meaningful actions (POST, PUT, PATCH, DELETE) or important GET requests
        $isImportantGet = $request->isMethod('GET') && (
            str_contains($request->path(), 'admin') ||
            str_contains($request->path(), 'parishioner') ||
            str_contains($request->path(), 'booking') ||
            str_contains($request->path(), 'event') ||
            str_contains($request->path(), 'gallery')
        );

        if (!$shouldSkip && ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH') || $request->isMethod('DELETE') || $isImportantGet)) {
            $user = Auth::guard('web')->user() ?? Auth::guard('parishioner')->user();
            
            // Only log if user is authenticated
            if ($user) {
                // Determine action based on route and method
                $action = $this->determineAction($request);
                $description = $this->getDescription($request);

                ActivityLog::record(
                    action: $action,
                    description: $description,
                    causer: $user,
                    properties: [
                        'route' => $request->route()?->getName(),
                        'path' => $request->path(),
                    ]
                );
            }
        }

        return $next($request);
    }

    protected function determineAction(Request $request): string
    {
        $method = $request->method();
        $path = $request->path();

        // Admin panel actions
        if (str_starts_with($path, 'admin')) {
            if ($method === 'GET') {
                return 'viewed_page';
            }
            if ($method === 'POST') {
                return 'performed_action';
            }
            if ($method === 'PUT' || $method === 'PATCH') {
                return 'updated_record';
            }
            if ($method === 'DELETE') {
                return 'deleted_record';
            }
        }

        // Parishioner portal actions
        if (str_starts_with($path, 'parishioner')) {
            if ($method === 'GET') {
                return 'viewed_page';
            }
            if ($method === 'POST') {
                return 'submitted_form';
            }
        }

        // General actions
        return match ($method) {
            'GET' => 'viewed_page',
            'POST' => 'created_record',
            'PUT', 'PATCH' => 'updated_record',
            'DELETE' => 'deleted_record',
            default => 'performed_action',
        };
    }

    protected function getDescription(Request $request): string
    {
        $method = $request->method();
        $path = $request->path();
        $routeName = $request->route()?->getName();

        if ($routeName) {
            return ucfirst(str_replace(['.', '_', '-'], ' ', $routeName));
        }

        $pathParts = explode('/', $path);
        $lastPart = end($pathParts);

        return match ($method) {
            'GET' => "Viewed: " . ucfirst(str_replace(['-', '_'], ' ', $lastPart)),
            'POST' => "Created: " . ucfirst(str_replace(['-', '_'], ' ', $lastPart)),
            'PUT', 'PATCH' => "Updated: " . ucfirst(str_replace(['-', '_'], ' ', $lastPart)),
            'DELETE' => "Deleted: " . ucfirst(str_replace(['-', '_'], ' ', $lastPart)),
            default => "Action on: " . ucfirst(str_replace(['-', '_'], ' ', $lastPart)),
        };
    }
}



