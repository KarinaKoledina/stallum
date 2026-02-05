@extends('layouts.app')

@section('title', 'Aufenthalte')

@section('content')
<div class="page-stays-index">
    <h1>Aufenthalte</h1>

    <p style="margin: 0 0 18px 0;">
        <a href="{{ route('stays.create') }}" class="btn">Aufenthalt starten</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Nr.</th>
                <th>Pferd</th>
                <th>Start</th>
                <th>Ende</th>
                <th>Dauer</th>
            </tr>
        </thead>

        <tbody>
        @forelse ($stays as $stay)
            @php
                $horse = $stay->horse;

                $start = $stay->start_time ?? $stay->started_at ?? null;
                $end = $stay->end_time ?? $stay->ended_at ?? null;

                $isActive = $start && !$end;
            @endphp

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    @if($horse)
                        ID {{ $horse->id }} – {{ $horse->name }}
                    @else
                        —
                    @endif
                </td>

                <td>{{ $start?->format('Y-m-d H:i') ?? '—' }}</td>
                <td>{{ $end?->format('Y-m-d H:i') ?? '—' }}</td>

                <td>
                    @if ($start && $end)
                        {{ $start->diff($end)->format('%H:%I') }}
                    @elseif ($isActive)
                        <span class="dauer-live live-duration"
                              data-start="{{ $start->toIso8601String() }}"
                              style="color:#c00;font-weight:700;">00:00</span>

                        @if ($stay->horse_id)
                            <form action="{{ route('stays.end', $stay->horse_id) }}"
                                  method="POST"
                                  style="display:inline;margin-left:8px;">
                                @csrf
                                <button type="submit" class="btn btn-small">Beenden</button>
                            </form>
                        @endif
                    @else
                        —
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Keine Aufenthalte vorhanden.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="bottom-bar">
        <a href="{{ url('/') }}" class="btn">Zurück zur Startseite</a>
    </div>

    <script>
        function pad2(n) {
            return String(n).padStart(2, '0');
        }

        function formatHM(totalMinutes) {
            const h = Math.floor(totalMinutes / 60);
            const m = totalMinutes % 60;
            return `${pad2(h)}:${pad2(m)}`;
        }

        function updateLiveDurations() {
            const now = Date.now();

            document.querySelectorAll('.live-duration').forEach(el => {
                const startMs = Date.parse(el.dataset.start);
                if (Number.isNaN(startMs)) return;

                const minutes = Math.floor((now - startMs) / 60000);
                el.textContent = formatHM(Math.max(0, minutes));
            });
        }

        updateLiveDurations();
        setInterval(updateLiveDurations, 60000);
    </script>
</div>
@endsection
