<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleManagementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('peran.kelola'), 403);

        return view('manage.roles.index', [
            'roles' => Role::query()->with('permissions')->orderBy('id')->get(),
            'permissions' => Permission::query()->orderBy('module')->orderBy('name')->get()->groupBy('module'),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('peran.kelola'), 403);
        $data = $request->validate([
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->setPermissions($data['permissions'] ?? []);

        return back()->with('status', "Permission untuk {$role->display_name} diperbarui.");
    }
}
