<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ortom;
use Illuminate\View\View;

class PublicAgendaController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->published()
            ->where('start_time', '>=', now()->startOfDay())
            ->with(['ortom:id,name,code,badge_color', 'aumLocation:id,name,slug,latitude,longitude,kelurahan'])
            ->orderBy('start_time')
            ->paginate(12)
            ->withQueryString();

        $ortoms = Ortom::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'code', 'badge_color']);

        return view('public.agenda', [
            'events' => $events,
            'ortoms' => $ortoms,
        ]);
    }
}
