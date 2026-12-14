<?php

namespace App\Http\Controllers;

use App\Models\MemberStatistic;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberStatisticController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authorizedUser($request, 'statistik.kirim', 'statistik.verifikasi');
        $query = MemberStatistic::query()->with(['ortom', 'submitter', 'verifier'])->latest('period_year')->latest('period_semester');
        $this->scopeToOrtom($query, $user);

        return view('manage.statistics.index', [
            'stats' => $query->paginate(15)->withQueryString(),
            'ortoms' => $this->ortomOptions($user),
            'user' => $user,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $this->authorizedUser($request, 'statistik.kirim');

        return view('manage.statistics.create', [
            'stat' => new MemberStatistic(['period_year' => now()->year, 'period_semester' => now()->month <= 6 ? 1 : 2, 'ortom_id' => $user->ortom_id]),
            'ortoms' => $this->ortomOptions($user),
            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'statistik.kirim');
        $data = $this->validated($request, $user);

        $exists = MemberStatistic::query()
            ->where('ortom_id', $data['ortom_id'])
            ->where('period_year', $data['period_year'])
            ->where('period_semester', $data['period_semester'])
            ->exists();
        if ($exists) {
            return back()->withErrors(['period_semester' => 'Laporan untuk Ortom dan periode ini sudah ada.'])->withInput();
        }

        $data['submitted_by'] = $user->id;
        $data['status'] = $request->input('action') === 'submit' ? 'submitted' : 'draft';
        $data['note'] = null;
        $data['verified_by'] = null;
        $data['verified_at'] = null;

        MemberStatistic::query()->create($data);

        return redirect()->route('manage.statistics.index')->with('status', $data['status'] === 'submitted' ? 'Laporan dikirim untuk verifikasi.' : 'Draf laporan disimpan.');
    }

    public function edit(Request $request, MemberStatistic $statistic): View
    {
        $user = $this->authorizedUser($request, 'statistik.kirim');
        $this->authorizeStatistic($statistic, $user);
        abort_unless(in_array($statistic->status, ['draft', 'rejected'], true), 403, 'Laporan yang sudah dikirim/diverifikasi tidak dapat diubah.');

        return view('manage.statistics.edit', [
            'stat' => $statistic,
            'ortoms' => $this->ortomOptions($user),
            'user' => $user,
        ]);
    }

    public function update(Request $request, MemberStatistic $statistic): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'statistik.kirim');
        $this->authorizeStatistic($statistic, $user);
        abort_unless(in_array($statistic->status, ['draft', 'rejected'], true), 403);
        $data = $this->validated($request, $user, $statistic);

        $exists = MemberStatistic::query()
            ->where('ortom_id', $data['ortom_id'])
            ->where('period_year', $data['period_year'])
            ->where('period_semester', $data['period_semester'])
            ->where('id', '!=', $statistic->id)
            ->exists();
        if ($exists) {
            return back()->withErrors(['period_semester' => 'Laporan untuk Ortom dan periode ini sudah ada.'])->withInput();
        }

        $data['status'] = $request->input('action') === 'submit' ? 'submitted' : 'draft';
        $data['note'] = $data['status'] === 'submitted' ? null : $statistic->note;
        $data['verified_by'] = null;
        $data['verified_at'] = null;
        $statistic->update($data);

        return redirect()->route('manage.statistics.index')->with('status', $data['status'] === 'submitted' ? 'Laporan dikirim untuk verifikasi.' : 'Draf laporan diperbarui.');
    }

    public function verify(Request $request, MemberStatistic $statistic): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'statistik.verifikasi');
        abort_unless($statistic->status === 'submitted', 422, 'Hanya laporan berstatus submitted yang bisa diverifikasi.');
        $statistic->update([
            'status' => 'verified',
            'verified_by' => $user->id,
            'verified_at' => now(),
            'note' => $request->string('note')->toString() ?: null,
        ]);

        return back()->with('status', 'Laporan statistik diverifikasi.');
    }

    public function reject(Request $request, MemberStatistic $statistic): RedirectResponse
    {
        $this->authorizedUser($request, 'statistik.verifikasi');
        abort_unless($statistic->status === 'submitted', 422, 'Hanya laporan berstatus submitted yang bisa ditolak.');
        $request->validate(['note' => ['nullable', 'string', 'max:255']]);
        $statistic->update([
            'status' => 'rejected',
            'verified_by' => null,
            'verified_at' => null,
            'note' => $request->string('note')->toString() ?: 'Perlu perbaikan data.',
        ]);

        return back()->with('status', 'Laporan statistik dikembalikan untuk perbaikan.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, User $user, ?MemberStatistic $statistic = null): array
    {
        $ortomIds = $this->ortomOptions($user)->pluck('id')->all();

        return $request->validate([
            'ortom_id' => ['required', 'integer', Rule::in($ortomIds)],
            'period_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'period_semester' => ['required', 'integer', Rule::in([1, 2])],
            'warga_male' => ['required', 'integer', 'min:0'],
            'warga_female' => ['required', 'integer', 'min:0'],
            'kader_male' => ['required', 'integer', 'min:0'],
            'kader_female' => ['required', 'integer', 'min:0'],
        ]);
    }

    /**
     * @return Collection<int, Ortom>
     */
    private function ortomOptions(User $user): Collection
    {
        $query = Ortom::query()->where('is_active', true)->orderBy('name');
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola', 'statistik.verifikasi']) && $user->ortom_id) {
            $query->where('id', $user->ortom_id);
        }

        return $query->get();
    }

    /**
     * @param  Builder<MemberStatistic>  $query
     */
    private function scopeToOrtom($query, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola', 'statistik.verifikasi']) && $user->ortom_id) {
            $query->where('ortom_id', $user->ortom_id);
        }
    }

    private function authorizeStatistic(MemberStatistic $statistic, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola', 'statistik.verifikasi']) && $statistic->ortom_id !== $user->ortom_id) {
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
