<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('pengguna.kelola'), 403);

        $query = User::query()->with(['role', 'ortom'])->orderBy('name');
        if ($request->user()->role?->name === 'admin-ortom') {
            $query->where('ortom_id', $request->user()->ortom_id);
        }

        $users = $query->paginate(15)->withQueryString();
        $pendingApplications = User::query()
            ->where('application_status', 'pending')
            ->when($request->user()->role?->name === 'admin-ortom', fn ($query) => $query->where('ortom_id', $request->user()->ortom_id))
            ->with(['ortom', 'role'])
            ->latest()
            ->get();

        return view('manage.users.index', compact('users', 'pendingApplications'));
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->hasPermission('pengguna.kelola'), 403);

        $actor = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'nbm' => 'nullable|string|max:25|unique:users,nbm',
            'ortom_id' => 'required|exists:ortoms,id',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:8',
        ]);

        if ($actor->role?->name === 'admin-ortom') {
            abort_unless((int) $data['ortom_id'] === (int) $actor->ortom_id, 403);
            $data['role_id'] = Role::query()->where('name', 'kontributor')->value('id');
        }

        $user = User::create($data + ['is_active' => true]);
        $user->forceFill(['application_status' => 'approved'])->save();

        return response()->json(['message' => 'Pengguna dibuat.', 'id' => $user->id], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        abort_unless($request->user()->hasPermission('pengguna.kelola'), 403);
        $actor = $request->user();
        if ($actor->role?->name === 'admin-ortom') {
            abort_unless((int) $user->ortom_id === (int) $actor->ortom_id, 403);
        }

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'nbm' => ['sometimes', 'nullable', 'string', 'max:25', Rule::unique('users')->ignore($user->id)],
            'is_active' => 'sometimes|boolean',
        ]);

        $user->update($data);

        return response()->json(['message' => 'Pengguna diperbarui.']);
    }

    public function processApplication(Request $request, User $user): JsonResponse
    {
        abort_unless($request->user()->hasPermission('pengguna.kelola'), 403);
        abort_unless($user->application_status === 'pending', 422);
        $actor = $request->user();
        if ($actor->role?->name === 'admin-ortom') {
            abort_unless((int) $user->ortom_id === (int) $actor->ortom_id, 403);
        }

        $data = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'note' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($user, $data) {
            $user->update([
                'application_status' => $data['decision'],
                'application_note' => $data['note'] ?? null,
                'application_processed_at' => now(),
                'is_active' => $data['decision'] === 'approved',
            ]);
        });

        return response()->json(['message' => 'Pengajuan diproses.']);
    }
}
