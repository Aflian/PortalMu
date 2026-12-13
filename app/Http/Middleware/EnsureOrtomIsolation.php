<?php

namespace App\Http\Middleware;

use App\Models\Ortom;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrtomIsolation
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if (in_array($user->role?->name, ['super-admin', 'editor-mpi'], true)) {
            return $next($request);
        }

        $routeUser = $request->route('user');
        if ($routeUser instanceof User) {
            $this->denyIfRouteTargetIsInOtherOrtom($user, $routeUser->ortom_id, $request);
        }

        $routeOrtom = $request->route('ortom');
        if ($routeOrtom instanceof Ortom) {
            $this->denyIfRouteTargetIsInOtherOrtom($user, $routeOrtom->getKey(), $request);
        }

        $inputOrtomId = $request->input('ortom_id');
        if ($inputOrtomId !== null) {
            $this->denyIfRouteTargetIsInOtherOrtom($user, $inputOrtomId, $request);
        }

        return $next($request);
    }

    private function denyIfRouteTargetIsInOtherOrtom(User $user, mixed $requestedOrtomId, Request $request): void
    {
        if ($requestedOrtomId !== null && (int) $requestedOrtomId !== (int) $user->ortom_id) {
            logger()->warning('Akses lintas Ortom ditolak.', [
                'user_id' => $user->getKey(),
                'user_ortom_id' => $user->ortom_id,
                'requested_ortom_id' => $requestedOrtomId,
                'route' => $request->route()?->uri(),
            ]);

            abort(403);
        }
    }
}
