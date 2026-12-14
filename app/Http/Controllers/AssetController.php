<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AumLocation;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authorizedUser($request, 'aset.kelola', 'aset.verifikasi');
        $query = Asset::query()->with(['ortom', 'aumLocation', 'verifier'])->latest();
        $this->scopeToOrtom($query, $user);

        return view('manage.assets.index', [
            'assets' => $query->paginate(15)->withQueryString(),
            'ortoms' => $this->ortomOptions($user),
            'types' => Asset::TYPES,
            'wakafStatuses' => Asset::WAKAF_STATUSES,
            'user' => $user,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $this->authorizedUser($request, 'aset.kelola');

        return view('manage.assets.create', [
            'asset' => new Asset(['asset_type' => 'tanah', 'wakaf_status' => 'belum', 'ortom_id' => $user->ortom_id]),
            'ortoms' => $this->ortomOptions($user),
            'locations' => $this->locationOptions($user),
            'types' => Asset::TYPES,
            'wakafStatuses' => Asset::WAKAF_STATUSES,
            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'aset.kelola');
        $data = $this->validated($request, $user);
        $data['created_by'] = $user->id;
        $data['is_verified'] = false;
        $data['verified_by'] = null;
        $data['verified_at'] = null;
        Asset::query()->create($data);

        return redirect()->route('manage.assets.index')->with('status', 'Aset disimpan dan menunggu verifikasi.');
    }

    public function edit(Request $request, Asset $asset): View
    {
        $user = $this->authorizedUser($request, 'aset.kelola');
        $this->authorizeAsset($asset, $user);

        return view('manage.assets.edit', [
            'asset' => $asset,
            'ortoms' => $this->ortomOptions($user),
            'locations' => $this->locationOptions($user),
            'types' => Asset::TYPES,
            'wakafStatuses' => Asset::WAKAF_STATUSES,
            'user' => $user,
        ]);
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'aset.kelola');
        $this->authorizeAsset($asset, $user);
        $data = $this->validated($request, $user);
        $data['is_verified'] = false;
        $data['verified_by'] = null;
        $data['verified_at'] = null;
        $asset->update($data);

        return redirect()->route('manage.assets.index')->with('status', 'Aset diperbarui dan perlu verifikasi ulang.');
    }

    public function destroy(Request $request, Asset $asset): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'aset.kelola');
        $this->authorizeAsset($asset, $user);
        $asset->delete();

        return redirect()->route('manage.assets.index')->with('status', 'Aset dihapus.');
    }

    public function verify(Request $request, Asset $asset): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'aset.verifikasi');
        $asset->forceFill([
            'is_verified' => true,
            'verified_by' => $user->id,
            'verified_at' => now(),
        ])->save();

        return back()->with('status', 'Aset diverifikasi.');
    }

    public function reject(Request $request, Asset $asset): RedirectResponse
    {
        $this->authorizedUser($request, 'aset.verifikasi');
        $asset->forceFill([
            'is_verified' => false,
            'verified_by' => null,
            'verified_at' => null,
        ])->save();

        return back()->with('status', 'Verifikasi aset dicabut/dikembalikan.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, User $user): array
    {
        $ortomIds = $this->ortomOptions($user)->pluck('id')->all();
        $locationIds = $this->locationOptions($user)->pluck('id')->all();

        return $request->validate([
            'ortom_id' => ['required', 'integer', Rule::in($ortomIds)],
            'aum_location_id' => ['nullable', 'integer', Rule::in($locationIds)],
            'asset_type' => ['required', 'string', Rule::in(array_keys(Asset::TYPES))],
            'name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'area_m2' => ['nullable', 'numeric', 'min:0'],
            'vehicle_kind' => ['nullable', 'string', 'max:60'],
            'wakaf_status' => ['required', 'string', Rule::in(array_keys(Asset::WAKAF_STATUSES))],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'estimated_value' => ['nullable', 'numeric', 'min:0'],
            'acquired_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
        ]);
    }

    /** @return Collection<int, Ortom> */
    private function ortomOptions(User $user): Collection
    {
        $query = Ortom::query()->where('is_active', true)->orderBy('name');
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola', 'aset.verifikasi']) && $user->ortom_id) {
            $query->where('id', $user->ortom_id);
        }

        return $query->get();
    }

    /** @return Collection<int, AumLocation> */
    private function locationOptions(User $user): Collection
    {
        $query = AumLocation::query()->orderBy('name')->select(['id', 'name', 'ortom_id']);
        $this->scopeToOrtom($query, $user);

        return $query->get();
    }

    /**
     * @param  Builder<Asset>|Builder<AumLocation>  $query
     */
    private function scopeToOrtom(Builder $query, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola', 'aset.verifikasi']) && $user->ortom_id) {
            $query->where('ortom_id', $user->ortom_id);
        }
    }

    private function authorizeAsset(Asset $asset, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola', 'aset.verifikasi']) && $asset->ortom_id !== $user->ortom_id) {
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
