@extends('layouts.app')

@section('title', 'Notizen')

@section('content')
<div class="page-horses-notes">
<h1>Pferd: {{ $horse->name }} – Notizen</h1>

<p class="meta">
    Pferd: ID {{ $horse->id }} – {{ $horse->name }}<br>
    Alter: {{ $horse->age }}<br>
    Rasse: {{ $horse->breed }}
</p>

@if ($errors->any())
    <div class="flash flash-error">
        <ul style="margin:0; padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('horses.notes.store', $horse) }}" method="POST">
    @csrf

    <label for="body">Nachricht</label>
    <textarea id="body" name="body">{{ old('body') }}</textarea>

    <div class="row">
        <button type="submit" class="btn">Speichern</button>
    </div>
</form>

<h2 style="margin-top:22px; margin-bottom:8px; font-size:16px;">Verlauf</h2>

<table>
    <thead>
        <tr>
            <th style="width:60px;">ID</th>
            <th style="width:180px;">Erstellt am</th>
            <th>Notiz</th>
            <th style="width:120px;">Aktionen</th>
        </tr>
    </thead>
    <tbody>
        @if (!isset($notes) || $notes->count() === 0)
            <tr>
                <td colspan="4">— Keine Notizen vorhanden</td>
            </tr>
        @else
            @foreach ($notes as $note)
                <tr>
                    <td>{{ $note->id }}</td>
                    <td>{{ $note->created_at }}</td>
                    <td>{{ $note->body }}</td>
                    <td>
                        <form action="{{ route('horses.notes.destroy', [$horse, $note]) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Wirklich löschen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-small">Löschen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>

<div class="bottom-bar">
    <a href="{{ route('horses.index') }}" class="btn">Zurück zu den Pferden</a>
</div>
</div>
@endsection
