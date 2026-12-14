<?php

namespace App\Http\Controllers;

use App\Models\AumLocation;
use App\Models\Event;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authorizedUser($request, 'agenda.kelola');
        $query = Event::query()->with(['ortom', 'aumLocation'])->latest('start_time');
        $this->scopeToOrtom($query, $user);

        return view('manage.events.index', [
            'events' => $query->paginate(15)->withQueryString(),
            'ortoms' => $this->ortomOptions($user),
            'locations' => $this->locationOptions($user),
            'types' => Event::TYPES,
            'user' => $user,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $this->authorizedUser($request, 'agenda.kelola');

        return view('manage.events.create', [
            'event' => new Event(['is_published' => true, 'event_type' => 'pengajian', 'recurrence' => 'none']),
            'ortoms' => $this->ortomOptions($user),
            'locations' => $this->locationOptions($user),
            'types' => Event::TYPES,
            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'agenda.kelola');
        $data = $this->validated($request, $user);
        $data['created_by'] = $user->id;
        Event::query()->create($data);

        return redirect()->route('manage.events.index')->with('status', 'Agenda berhasil disimpan.');
    }

    public function edit(Request $request, Event $event): View
    {
        $user = $this->authorizedUser($request, 'agenda.kelola');
        $this->authorizeEvent($event, $user);

        return view('manage.events.edit', [
            'event' => $event,
            'ortoms' => $this->ortomOptions($user),
            'locations' => $this->locationOptions($user),
            'types' => Event::TYPES,
            'user' => $user,
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'agenda.kelola');
        $this->authorizeEvent($event, $user);
        $event->update($this->validated($request, $user, $event));

        return redirect()->route('manage.events.index')->with('status', 'Agenda diperbarui.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'agenda.kelola');
        $this->authorizeEvent($event, $user);
        $event->delete();

        return redirect()->route('manage.events.index')->with('status', 'Agenda dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, User $user, ?Event $event = null): array
    {
        $ortomIds = $this->ortomOptions($user)->pluck('id')->all();
        $locationIds = $this->locationOptions($user)->pluck('id')->all();

        $data = $request->validate([
            'ortom_id' => ['required', 'integer', Rule::in($ortomIds)],
            'aum_location_id' => ['nullable', 'integer', Rule::in($locationIds)],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('events', 'slug')->ignore($event?->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'event_type' => ['required', 'string', Rule::in(array_keys(Event::TYPES))],
            'location_name' => ['nullable', 'string', 'max:180'],
            'start_time' => ['required', 'date'],
            'end_time' => ['nullable', 'date', 'after_or_equal:start_time'],
            'recurrence' => ['required', 'string', Rule::in(['none', 'weekly', 'monthly'])],
            'recurrence_until' => ['nullable', 'date', 'after_or_equal:start_time'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title'], $event?->id);

        if (! empty($data['aum_location_id'])) {
            $location = AumLocation::query()->find($data['aum_location_id']);
            if ($location instanceof AumLocation && $location->ortom_id !== (int) $data['ortom_id'] && ! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola'])) {
                abort(422, 'Lokasi AUM tidak sesuai Ortom.');
            }
            if ($location instanceof AumLocation && ($data['location_name'] === null || $data['location_name'] === '')) {
                $data['location_name'] = $location->name;
            }
        }

        return $data;
    }

    private function uniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug !== null && $slug !== '' ? $slug : $title);
        $base = $base !== '' ? $base : 'agenda';
        $candidate = $base;
        $counter = 2;
        while (Event::query()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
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
     * @return Collection<int, AumLocation>
     */
    private function locationOptions(User $user): Collection
    {
        $query = AumLocation::query()->orderBy('name')->select(['id', 'name', 'ortom_id', 'kelurahan']);
        $this->scopeToOrtom($query, $user);

        return $query->get();
    }

    /**
     * @param  Builder<Event>|Builder<AumLocation>  $query
     */
    private function scopeToOrtom(Builder $query, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $user->ortom_id) {
            $query->where('ortom_id', $user->ortom_id);
        }
    }

    private function authorizeEvent(Event $event, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $event->ortom_id !== $user->ortom_id) {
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
