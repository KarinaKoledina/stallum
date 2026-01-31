@extends('layouts.app')

@section('title', 'Pferd: ' . $horse->name . ' — Notizen')

@section('content')
<div class="page-horse-notes">
    <h1>Pferd: {{ $horse->name }} — Notizen</h1>

    <div class="meta">
        <div>Pferd: ID {{ $horse->id }} — {{ $horse->name }}</div>
    </div>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('horses.notes.store', $horse) }}" method="POST">
        @csrf

        <label class="label" for="body">Notiz</label>
        <textarea id="body" name="body">{{ old('body') }}</textarea>

        <div class="row">
            <button type="submit" class="btn">Speichern</button>
        </div>
    </form>

    <h2 style="margin-top:22px;">Verlauf</h2>

    <table style="width:100%; table-layout:fixed;">
        <thead>
            <tr>
                <th style="width:70px;">ID</th>
                <th style="width:170px;">Erstellt am</th>
                <th>Notiz</th>
                <th style="width:140px;">Aktionen</th>
            </tr>
        </thead>
        <tbody>
        @if ($notes->count() === 0)
            <tr>
                <td colspan="4">— Keine Notizen vorhanden</td>
            </tr>
        @else
            @foreach ($notes as $note)
                <tr>
                    <td>{{ $note->id }}</td>
                    <td>{{ $note->created_at }}</td>
                    <td style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        {{ $note->body }}
                    </td>
                    <td>
                        <form action="{{ route('horses.notes.destroy', [$horse, $note]) }}" method="POST" onsubmit="return confirm('Wirklich löschen?');">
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

    <div class="nav-back">
        <a href="{{ route('horses.index') }}" class="btn">← Zurück zu den Pferden</a>
    </div>
</div>
@endsection
