<?php

namespace App\Http\Middleware;

use App\Models\Ortom;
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

        if ($user->role?->name === 'super-admin' || $user->role?->name === 'editor-mpi') {
            return $next($request);
        }

        $ortomId = $request->route('ortom');
        if ($ortomId instanceof Ortom) {
            $ortomId = $ortomId->getKey();
        }

        $ortomId ??= $request->input('ortom_id');

        if ($ortomId !== null && (int) $ortomId !== (int) $user->ortom_id) {
            logger()->warning('Akses lintas Ortom ditolak.', [
                'user_id' => $user->getKey(),
                'user_ortom_id' => $user->ortom_id,
                'requested_ortom_id' => $ortomId,
                'route' => $request->route()?->uri(),
            ]);

            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return $next($request);
    }
}
