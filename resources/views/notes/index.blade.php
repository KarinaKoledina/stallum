@extends('layouts.app')

@section('title', 'Notizenübersicht')

@section('content')
<div class="page-notes-index">
    <h1>Notizenübersicht</h1>
    <div style="margin-top:-10px;margin-bottom:14px;font-size:13px;color:#555;">
        Systemübersicht – Notizen aller Pferde
    </div>

    <p class="meta">Gesamtzahl: {{ $notes->count() }}</p>

    <form method="GET" action="{{ route('notes.index') }}" style="margin: 0 0 14px 0;">
        <label for="horse_id" style="margin-right:8px;">Filter:</label>

        <select id="horse_id" name="horse_id" class="btn" style="padding: 6px 10px;">
            <option value="">Alle Pferde</option>
            @foreach ($horses as $horse)
                <option value="{{ $horse->id }}" @if(($horseId ?? null) === $horse->id) selected @endif>
                    ID {{ $horse->id }} – {{ $horse->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn" style="margin-left:8px;">Anwenden</button>

        @if (!empty($horseId))
            <a href="{{ route('notes.index') }}" class="btn" style="margin-left:8px;">Zurücksetzen</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Nr.</th>
                <th>Pferd</th>
                <th>Erstellt am</th>
                <th>Text</th>
                <th>Aktionen</th>
            </tr>
        </thead>

        <tbody>
        @forelse ($notes as $note)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($note->horse)
                        ID {{ $note->horse->id }} – {{ $note->horse->name }}
                    @else
                        —
                    @endif
                </td>
                <td>{{ $note->created_at }}</td>
                <td>{{ $note->body }}</td>
                <td>
                    @if ($note->horse)
                        <a href="{{ route('horses.notes.edit', $note->horse) }}" class="btn btn-small">Öffnen</a>
                    @else
                        —
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Keine Einträge vorhanden.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="bottom-bar">
        <a href="{{ url('/') }}" class="btn">Zurück zur Startseite</a>
    </div>
</div>
@endsection
