<?php

namespace App\Http\Controllers;

use App\Models\Horse;
use App\Models\Stay;
use App\Models\HorseNote;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HorseController extends Controller
{
    public function index()
    {
        $horses = Horse::query()
            ->withExists([
                'stays as has_active_stay' => function ($query) {
                    $query->whereNull('end_time');
                }
            ])
            ->orderBy('id')
            ->get();

        return view('horses.index', ['horses' => $horses]);
    }

    public function notesIndex(Request $request)
    {
        $horses = Horse::query()
            ->orderBy('name')
            ->get();

        $horseId = $request->query('horse_id');

        $notesQuery = HorseNote::query()
            ->with('horse')
            ->orderByDesc('created_at');

        if ($horseId) {
            $notesQuery->where('horse_id', (int) $horseId);
        }

        $notes = $notesQuery->get();

        return view('notes.index', [
            'horses' => $horses,
            'notes' => $notes,
            'horseId' => $horseId ? (int) $horseId : null,
        ]);
    }

    public function editNotes(Horse $horse)
    {
        $notes = HorseNote::query()
            ->where('horse_id', $horse->id)
            ->orderByDesc('created_at')
            ->get();

        return view('horses.notes', [
            'horse' => $horse,
            'notes' => $notes,
        ]);
    }

    public function updateNotes(Request $request, Horse $horse)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string'],
        ]);

        $horse->update([
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('horses.notes.edit', $horse)
            ->with('success', 'Notizen gespeichert');
    }

    public function storeNote(Request $request, Horse $horse)
    {
        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        HorseNote::create([
            'horse_id' => $horse->id,
            'author_lastname' => '—',
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('horses.notes.edit', $horse)
            ->with('success', 'Notiz gespeichert');
    }

    public function destroyNote(Horse $horse, HorseNote $note)
    {
        if ((int) $note->horse_id !== (int) $horse->id) {
            abort(404);
        }

        $note->delete();

        return redirect()
            ->route('horses.notes.edit', $horse)
            ->with('success', 'Notiz gelöscht');
    }

    public function create()
    {
        return view('horses.create');
    }

    private function resetDemoAutoIncrementIfHorsesEmpty(): void
    {
        if (Horse::count() !== 0) {
            return;
        }

        if (Schema::hasTable('stays')) {
            DB::table('stays')->delete();
            try {
                DB::statement('ALTER TABLE stays AUTO_INCREMENT = 1');
            } catch (\Throwable $e) {
            }
        }

        if (Schema::hasTable('horse_notes')) {
            DB::table('horse_notes')->delete();
            try {
                DB::statement('ALTER TABLE horse_notes AUTO_INCREMENT = 1');
            } catch (\Throwable $e) {
            }
        }

        try {
            DB::statement('ALTER TABLE horses AUTO_INCREMENT = 1');
        } catch (\Throwable $e) {
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0'],
            'breed' => ['required', 'string', 'max:255'],
        ]);

        $this->resetDemoAutoIncrementIfHorsesEmpty();

        Horse::create($validated);

        return redirect()
            ->route('horses.index')
            ->with('success', 'Pferd gespeichert');
    }

    public function edit(Horse $horse)
    {
        return view('horses.edit', ['horse' => $horse]);
    }

    public function update(Request $request, Horse $horse)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0'],
            'breed' => ['required', 'string', 'max:255'],
        ]);

        $horse->update($validated);

        return redirect()
            ->route('horses.index')
            ->with('success', 'Pferd gespeichert');
    }

    public function destroy(Horse $horse)
    {
        $horse->delete();

        return redirect()
            ->route('horses.index')
            ->with('success', 'Pferd gelöscht');
    }

    public function report(Request $request, Horse $horse)
    {
        $fromRaw = $request->query('from');
        $toRaw = $request->query('to');

        $from = $fromRaw ? Carbon::parse($fromRaw) : null;
        $to = $toRaw ? Carbon::parse($toRaw) : null;

        $query = Stay::query()
            ->where('horse_id', $horse->id)
            ->orderByDesc('start_time');

        if ($from) {
            $query->where('start_time', '>=', $from);
        }

        if ($to) {
            $query->where('start_time', '<=', $to);
        }

        $stays = $query->get();
        $now = Carbon::now();

        $rows = $stays->map(function ($stay) use ($now) {
            $start = Carbon::parse($stay->start_time);
            $end = $stay->end_time ? Carbon::parse($stay->end_time) : null;

            $seconds = $end
                ? $start->diffInSeconds($end)
                : $start->diffInSeconds($now);

            return [
                'start' => $start,
                'end' => $end,
                'seconds' => $seconds,
                'is_active' => $end === null,
            ];
        });

        $totalSeconds = $rows->sum('seconds');

        return view('horses.report', [
            'horse' => $horse,
            'rows' => $rows,
            'from' => $fromRaw,
            'to' => $toRaw,
            'totalSeconds' => $totalSeconds,
        ]);
    }
}
