<?php

namespace App\Http\Controllers;

use App\Models\Horse;
use App\Models\Stay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StableStayController extends Controller
{
    public function index(): View
    {
        $stays = Stay::query()
            ->with('horse')
            ->orderByDesc('id')
            ->get();

        return view('stays.index', compact('stays'));
    }

    public function create(): View
    {
        $horses = Horse::query()
            ->orderBy('name')
            ->get();

        return view('stays.create', compact('horses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'horse_id' => ['required', 'integer', 'exists:horses,id'],
        ]);

        $horseId = (int) $data['horse_id'];

        if ($this->hasActiveStay($horseId)) {
            return redirect()
                ->route('stays.index')
                ->with('error', 'Für dieses Pferd läuft bereits ein Aufenthalt.');
        }

        try {
            Stay::create([
                'horse_id' => $horseId,
                'start_time' => now(),
                'end_time' => null,
            ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('stays.index')
                ->with('error', 'Start nicht möglich. Es existiert bereits ein aktiver Aufenthalt.');
        }

        return redirect()
            ->route('stays.index')
            ->with('success', 'Aufenthalt gestartet.');
    }

    public function start(Horse $horse): RedirectResponse
    {
        if ($this->hasActiveStay($horse->id)) {
            return redirect()
                ->route('stays.index')
                ->with('error', 'Für dieses Pferd läuft bereits ein Aufenthalt.');
        }

        try {
            Stay::create([
                'horse_id' => $horse->id,
                'start_time' => now(),
                'end_time' => null,
            ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('stays.index')
                ->with('error', 'Start nicht möglich. Es existiert bereits ein aktiver Aufenthalt.');
        }

        return redirect()
            ->route('stays.index')
            ->with('success', 'Aufenthalt gestartet.');
    }

    public function end(Horse $horse): RedirectResponse
    {
        $active = $this->getActiveStay($horse->id);

        if (!$active) {
            return redirect()
                ->route('stays.index')
                ->with('error', 'Kein aktiver Aufenthalt gefunden.');
        }

        $active->update([
            'end_time' => now(),
        ]);

        return redirect()
            ->route('stays.index')
            ->with('success', 'Aufenthalt beendet.');
    }

    private function hasActiveStay(int $horseId): bool
    {
        return Stay::query()
            ->where('horse_id', $horseId)
            ->whereNull('end_time')
            ->exists();
    }

    private function getActiveStay(int $horseId): ?Stay
    {
        return Stay::query()
            ->where('horse_id', $horseId)
            ->whereNull('end_time')
            ->orderByDesc('id')
            ->first();
    }
}
