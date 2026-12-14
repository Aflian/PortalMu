<?php

namespace App\Http\Controllers;

use App\Models\CadreMember;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CadreMemberController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authorizedUser($request, 'kader.kelola');
        $query = CadreMember::query()->with(['ortom', 'creator'])->latest();
        $this->scopeToOrtom($query, $user);

        return view('manage.cadres.index', [
            'cadres' => $query->paginate(20)->withQueryString(),
            'ortoms' => $this->ortomOptions($user),
            'user' => $user,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $this->authorizedUser($request, 'kader.kelola');

        return view('manage.cadres.create', [
            'cadre' => new CadreMember(['is_active' => true, 'ortom_id' => $user->ortom_id]),
            'ortoms' => $this->ortomOptions($user),
            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'kader.kelola');
        $data = $this->validated($request, $user);
        $data['created_by'] = $user->id;
        $data['is_active'] = $request->boolean('is_active');
        CadreMember::query()->create($data);

        return redirect()->route('manage.cadres.index')->with('status', 'Data kader disimpan (internal).');
    }

    public function edit(Request $request, CadreMember $cadre): View
    {
        $user = $this->authorizedUser($request, 'kader.kelola');
        $this->authorizeCadre($cadre, $user);

        return view('manage.cadres.edit', [
            'cadre' => $cadre,
            'ortoms' => $this->ortomOptions($user),
            'user' => $user,
        ]);
    }

    public function update(Request $request, CadreMember $cadre): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'kader.kelola');
        $this->authorizeCadre($cadre, $user);
        $data = $this->validated($request, $user, $cadre);
        $data['is_active'] = $request->boolean('is_active');
        $cadre->update($data);

        return redirect()->route('manage.cadres.index')->with('status', 'Data kader diperbarui.');
    }

    public function destroy(Request $request, CadreMember $cadre): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'kader.kelola');
        $this->authorizeCadre($cadre, $user);
        $cadre->delete();

        return redirect()->route('manage.cadres.index')->with('status', 'Data kader dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, User $user, ?CadreMember $cadre = null): array
    {
        $ortomIds = $this->ortomOptions($user)->pluck('id')->all();

        return $request->validate([
            'ortom_id' => ['required', 'integer', Rule::in($ortomIds)],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'nbm' => ['nullable', 'string', 'max:25', Rule::unique('cadre_members', 'nbm')->ignore($cadre?->id)],
            'full_name' => ['required', 'string', 'max:150'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'birth_date' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:100'],
            'join_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /** @return Collection<int, Ortom> */
    private function ortomOptions(User $user): Collection
    {
        $query = Ortom::query()->where('is_active', true)->orderBy('name');
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $user->ortom_id) {
            $query->where('id', $user->ortom_id);
        }

        return $query->get();
    }

    /**
     * @param  Builder<CadreMember>  $query
     */
    private function scopeToOrtom(Builder $query, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $user->ortom_id) {
            $query->where('ortom_id', $user->ortom_id);
        }
    }

    private function authorizeCadre(CadreMember $cadre, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $cadre->ortom_id !== $user->ortom_id) {
            abort(403);
        }
    }

    private function authorizedUser(Request $request, string ...$permissions): User
    {
        $user = $request->user();
        /** @var array<int, string> $permissionList */
        $permissionList = array_values($permissions);
        abort_unless($user instanceof User && $user->hasAnyPermission($permissionList), 403);

        return $user;
    }
}
