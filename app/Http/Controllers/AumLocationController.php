<?php

namespace App\Http\Controllers;

use App\Models\AumLocation;
use App\Models\Ortom;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AumLocationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authorizedUser($request, 'aum.kelola');

        $query = AumLocation::query()->with(['ortom', 'creator', 'verifier'])->latest();
        $this->scopeToOrtom($query, $user);

        $locations = $query->paginate(15)->withQueryString();

        return view('manage.aum.index', [
            'locations' => $locations,
            'ortoms' => $this->ortomOptions($user),
            'categories' => AumLocation::CATEGORIES,
            'user' => $user,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $this->authorizedUser($request, 'aum.kelola');

        return view('manage.aum.create', [
            'location' => new AumLocation,
            'ortoms' => $this->ortomOptions($user),
            'categories' => AumLocation::CATEGORIES,
            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'aum.kelola');
        $data = $this->validated($request, $user);
        $data['created_by'] = $user->id;
        $data['is_verified'] = false;
        $data['verified_by'] = null;
        $data['verified_at'] = null;

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('aum', 'public');
        }

        AumLocation::query()->create($data);

        return redirect()->route('manage.aum.index')->with('status', 'Lokasi AUM disimpan dan menunggu verifikasi.');
    }

    public function edit(Request $request, AumLocation $aum): View
    {
        $user = $this->authorizedUser($request, 'aum.kelola');
        $this->authorizeLocation($aum, $user);

        return view('manage.aum.edit', [
            'location' => $aum,
            'ortoms' => $this->ortomOptions($user),
            'categories' => AumLocation::CATEGORIES,
            'user' => $user,
        ]);
    }

    public function update(Request $request, AumLocation $aum): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'aum.kelola');
        $this->authorizeLocation($aum, $user);
        $data = $this->validated($request, $user, $aum);

        // Perubahan lokasi oleh admin butuh verifikasi ulang.
        $data['is_verified'] = false;
        $data['verified_by'] = null;
        $data['verified_at'] = null;

        if ($request->hasFile('photo')) {
            $old = $aum->photo_path;
            $data['photo_path'] = $request->file('photo')->store('aum', 'public');
            if (is_string($old) && $old !== '') {
                Storage::disk('public')->delete($old);
            }
        }

        $aum->update($data);

        return redirect()->route('manage.aum.index')->with('status', 'Lokasi AUM diperbarui dan menunggu verifikasi ulang.');
    }

    public function destroy(Request $request, AumLocation $aum): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'aum.kelola');
        $this->authorizeLocation($aum, $user);
        $aum->delete();

        return redirect()->route('manage.aum.index')->with('status', 'Lokasi AUM dihapus.');
    }

    public function verify(Request $request, AumLocation $aum): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'aum.verifikasi');
        $aum->forceFill([
            'is_verified' => true,
            'verified_by' => $user->id,
            'verified_at' => now(),
        ])->save();

        return back()->with('status', 'Lokasi AUM diverifikasi.');
    }

    public function reject(Request $request, AumLocation $aum): RedirectResponse
    {
        $this->authorizedUser($request, 'aum.verifikasi');
        $aum->forceFill([
            'is_verified' => false,
            'verified_by' => null,
            'verified_at' => null,
        ])->save();

        return back()->with('status', 'Verifikasi lokasi AUM dicabut. Lokasi perlu diperbaiki.');
    }

    public function map(): View
    {
        $categories = AumLocation::CATEGORIES;
        $kelurahans = AumLocation::query()->verified()->whereNotNull('kelurahan')->where('kelurahan', '!=', '')->distinct()->orderBy('kelurahan')->pluck('kelurahan');

        return view('public.map', [
            'categories' => $categories,
            'kelurahans' => $kelurahans,
        ]);
    }

    public function geojson(Request $request): JsonResponse
    {
        $category = $request->string('category')->toString();
        $kelurahan = $request->string('kelurahan')->toString();

        /** @var array{type:string,features:array<int,array<string,mixed>>} $payload */
        $payload = cache()->remember('portal:map:geojson', now()->addHours(12), function (): array {
            $locations = AumLocation::query()
                ->verified()
                ->with('ortom:id,name,code,badge_color')
                ->select(['id', 'ortom_id', 'name', 'slug', 'aum_category', 'kecamatan', 'kelurahan', 'address', 'latitude', 'longitude', 'description', 'photo_path', 'phone'])
                ->orderBy('name')
                ->get();

            return [
                'type' => 'FeatureCollection',
                'features' => $locations->map(function (AumLocation $location): array {
                    $photo = $location->photo_path ? Storage::disk('public')->url($location->photo_path) : null;

                    return [
                        'type' => 'Feature',
                        'geometry' => [
                            'type' => 'Point',
                            'coordinates' => [(float) $location->longitude, (float) $location->latitude],
                        ],
                        'properties' => [
                            'id' => $location->id,
                            'name' => $location->name,
                            'slug' => $location->slug,
                            'category' => $location->aum_category,
                            'category_label' => AumLocation::CATEGORIES[$location->aum_category] ?? $location->aum_category,
                            'kecamatan' => $location->kecamatan,
                            'kelurahan' => $location->kelurahan,
                            'address' => $location->address,
                            'description' => $location->description,
                            'phone' => $location->phone,
                            'photo_url' => $photo,
                            'ortom_name' => $location->ortom?->name,
                            'ortom_code' => $location->ortom?->code,
                            'ortom_color' => $location->ortom->badge_color ?? '#006837',
                            'maps_url' => 'https://www.google.com/maps/search/?api=1&query='.$location->latitude.','.$location->longitude,
                        ],
                    ];
                })->values()->all(),
            ];
        });

        $features = $payload['features'];
        if ($category !== '' && array_key_exists($category, AumLocation::CATEGORIES)) {
            $features = array_values(array_filter($features, fn (array $f): bool => ($f['properties']['category'] ?? null) === $category));
        }
        if ($kelurahan !== '') {
            $features = array_values(array_filter($features, fn (array $f): bool => ($f['properties']['kelurahan'] ?? null) === $kelurahan));
        }
        $payload['features'] = $features;

        return response()->json($payload)
            ->header('Cache-Control', 'public, max-age=600');
    }

    public function relatedPosts(AumLocation $aumLocation): JsonResponse
    {
        abort_unless($aumLocation->is_verified, 404);

        $posts = Post::query()
            ->withoutGlobalScope('ortom')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('ortom_id', $aumLocation->ortom_id)
            ->select(['id', 'title', 'slug', 'published_at'])
            ->latest('published_at')
            ->limit(5)
            ->get()
            ->map(fn (Post $post): array => [
                'title' => $post->title,
                'url' => route('posts.show', $post->slug),
                'published_at' => $post->published_at?->translatedFormat('d M Y'),
            ])
            ->values()
            ->all();

        return response()->json(['posts' => $posts]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, User $user, ?AumLocation $location = null): array
    {
        $ortomIds = $this->ortomOptions($user)->pluck('id')->all();

        $data = $request->validate([
            'ortom_id' => ['required', 'integer', Rule::in($ortomIds)],
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('aum_locations', 'slug')->ignore($location?->id)],
            'aum_category' => ['required', 'string', Rule::in(array_keys(AumLocation::CATEGORIES))],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'file', 'image', 'max:4096'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['name'], $location?->id);
        $data['latitude'] = number_format((float) $data['latitude'], 8, '.', '');
        $data['longitude'] = number_format((float) $data['longitude'], 8, '.', '');

        return $data;
    }

    private function uniqueSlug(?string $slug, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug !== null && $slug !== '' ? $slug : $name);
        $base = $base !== '' ? $base : 'aum';
        $candidate = $base;
        $counter = 2;
        while (AumLocation::query()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $base.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }

    /**
     * @return Collection<int, Ortom>
     */
    private function ortomOptions(User $user): Collection
    {
        $query = Ortom::query()->where('is_active', true)->orderBy('name');
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $user->ortom_id) {
            $query->where('id', $user->ortom_id);
        }

        return $query->get();
    }

    /**
     * @param  Builder<AumLocation>  $query
     */
    private function scopeToOrtom($query, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $user->ortom_id) {
            $query->where('ortom_id', $user->ortom_id);
        }
    }

    private function authorizeLocation(AumLocation $location, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $location->ortom_id !== $user->ortom_id) {
            abort(403);
        }
    }

    private function authorizedUser(Request $request, string $permission): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission($permission), 403);

        return $user;
    }
}
