<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $isGlobal = in_array($user->role?->name, ['super-admin', 'editor-mpi'], true);

        $posts = Post::query()
            ->with(['author', 'ortom', 'category'])
            ->when(! $isGlobal, fn ($query) => $query->where('ortom_id', $user->ortom_id));

        $users = User::query()
            ->with(['role', 'ortom'])
            ->when(! $isGlobal, fn ($query) => $query->where('ortom_id', $user->ortom_id));

        $statusCounts = [
            'draft' => (clone $posts)->where('status', 'draft')->count(),
            'pending' => (clone $posts)->where('status', 'pending')->count(),
            'revision' => (clone $posts)->where('status', 'revision')->count(),
            'published' => (clone $posts)->where('status', 'published')->count(),
            'rejected' => (clone $posts)->where('status', 'rejected')->count(),
        ];

        $recentPosts = (clone $posts)
            ->latest()
            ->limit(6)
            ->get();

        $statistics = [
            'activeUsers' => (clone $users)->where('is_active', true)->count(),
            'pendingApplications' => (clone $users)->where('application_status', 'pending')->count(),
            'totalPosts' => (clone $posts)->count(),
            'roleCount' => $isGlobal ? Role::query()->count() : null,
        ];

        $unreadNotifications = $user->unreadNotifications()->count();

        return view('manage.dashboard', [
            'user' => $user,
            'isGlobal' => $isGlobal,
            'statusCounts' => $statusCounts,
            'recentPosts' => $recentPosts,
            'statistics' => $statistics,
            'unreadNotifications' => $unreadNotifications,
        ]);
    }
}
