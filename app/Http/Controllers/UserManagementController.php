<?php

namespace App\Http\Controllers;

use App\Models\Ortom;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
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
        $ortoms = Ortom::query()->active()->orderBy('name')->get(['id', 'name']);
        $roles = $request->user()->role?->name === 'super-admin'
            ? Role::query()->orderBy('display_name')->get(['id', 'name', 'display_name'])
            : Role::query()->where('name', 'kontributor')->get(['id', 'name', 'display_name']);

        return view('manage.users.index', compact('users', 'pendingApplications', 'ortoms', 'roles'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->hasPermission('pengguna.kelola'), 403);

        $actor = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'nbm' => 'nullable|string|max:25|unique:users,nbm',
            'ortom_id' => ['required', Rule::exists('ortoms', 'id')->where('is_active', true)],
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:8',
        ]);

        if ($actor->role?->name === 'admin-ortom') {
            abort_unless((int) $data['ortom_id'] === (int) $actor->ortom_id, 403);
            $data['role_id'] = Role::query()->where('name', 'kontributor')->value('id');
        }

        $user = User::create($data + ['is_active' => true]);
        $user->forceFill(['application_status' => 'approved'])->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Pengguna dibuat.', 'id' => $user->id], 201);
        }

        return back()->with('status', 'Pengguna berhasil dibuat.');
    }

    public function update(Request $request, User $user): JsonResponse|RedirectResponse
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
            'ortom_id' => ['sometimes', 'required', Rule::exists('ortoms', 'id')->where('is_active', true)],
            'role_id' => 'sometimes|required|exists:roles,id',
            'password' => 'sometimes|nullable|string|min:8|confirmed',
        ]);

        if ($actor->role?->name === 'admin-ortom') {
            abort_unless(! array_key_exists('ortom_id', $data) || (int) $data['ortom_id'] === (int) $actor->ortom_id, 403);
            abort_unless(! array_key_exists('role_id', $data) || (int) $data['role_id'] === (int) Role::query()->where('name', 'kontributor')->value('id'), 403);
        }

        if (! array_key_exists('password', $data) || $data['password'] === null || $data['password'] === '') {
            unset($data['password']);
        }

        $user->update($data);

        return $request->expectsJson()
            ? response()->json(['message' => 'Pengguna diperbarui.'])
            : back()->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function processApplication(Request $request, User $user): JsonResponse|RedirectResponse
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
            $user->forceFill([
                'application_status' => $data['decision'],
                'application_note' => $data['note'] ?? null,
                'application_processed_at' => now(),
                'is_active' => $data['decision'] === 'approved',
            ])->save();
        });

        return $request->expectsJson()
            ? response()->json(['message' => 'Pengajuan diproses.'])
            : back()->with('status', 'Pengajuan akun berhasil diproses.');
    }
}
