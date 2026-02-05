@extends('layouts.app')

@section('title', 'Pferde')

@section('content')
<div class="page-horses-index">
    <h1>Pferde</h1>

    <p class="meta">Gesamtzahl der Pferde: {{ $horses->count() }}</p>

    <div class="page-actions">
        <div class="btn-group">
            <a href="{{ route('horses.create') }}" class="btn">Pferd hinzufügen</a>
            <a href="{{ route('notes.index') }}" class="btn">Notizenübersicht</a>
        </div>
    </div>

    <table class="horses-table">
        <thead>
            <tr>
                <th>Nr.</th>
                <th>ID</th>
                <th>Name</th>
                <th>Status</th>
                <th>Aktionen</th>
            </tr>
        </thead>

        <tbody>
        @forelse ($horses as $horse)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $horse->id }}</td>
                <td>{{ $horse->name }}</td>
                <td>
                    @if ($horse->has_active_stay)
                        <span class="status-active">Aktiv</span>
                    @else
                        Kein aktiver Aufenthalt
                    @endif
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('horses.notes.edit', $horse) }}" class="btn btn-small">Öffnen</a>
                        <a href="{{ route('horses.edit', $horse) }}" class="btn btn-small">Bearbeiten</a>
                        <form action="{{ route('horses.destroy', $horse) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-small" onclick="return confirm('Wirklich löschen?');">Löschen</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Keine Pferde vorhanden.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="bottom-bar">
        <a href="{{ url('/') }}" class="btn">Zurück zur Startseite</a>
    </div>
</div>
@endsection
