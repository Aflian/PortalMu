<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ortom;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PublicAgendaController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $ortomId = $request->integer('ortom_id');
        $monthValue = $request->string('month')->toString();

        try {
            $calendarMonth = $monthValue !== ''
                ? Carbon::createFromFormat('Y-m', $monthValue)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Throwable) {
            $calendarMonth = now()->startOfMonth();
        }

        $query = Event::query()
            ->published();

        if ($status === 'hadir') {
            $query->where('start_time', '>=', now()->startOfDay());
        } elseif ($status === 'lewat') {
            $query->where('end_time', '<', now());
        }

        if ($ortomId > 0) {
            $query->where('ortom_id', $ortomId);
        }

        $events = $query
            ->with(['ortom:id,name,code,badge_color', 'aumLocation:id,name,slug,latitude,longitude,kelurahan'])
            ->orderBy('start_time')
            ->paginate(12)
            ->withQueryString();

        $ortoms = Ortom::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'code', 'badge_color']);

        $calendarQuery = Event::query()->published()
            ->where('start_time', '>=', $calendarMonth)
            ->where('start_time', '<', $calendarMonth->copy()->addMonth());
        if ($ortomId > 0) {
            $calendarQuery->where('ortom_id', $ortomId);
        }
        $calendarEvents = $calendarQuery
            ->with(['ortom:id,name,code,badge_color', 'aumLocation:id,name,slug,latitude,longitude,kelurahan'])
            ->orderBy('start_time')
            ->get();

        return view('public.agenda', [
            'events' => $events,
            'ortoms' => $ortoms,
            'status' => $status,
            'ortomId' => $ortomId,
            'calendarMonth' => $calendarMonth,
            'calendarEvents' => $calendarEvents,
        ]);
    }
}
