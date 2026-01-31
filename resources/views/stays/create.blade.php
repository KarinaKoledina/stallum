@extends('layouts.app')

@section('title', 'Aufenthalt starten')

@section('content')
    <h1>Aufenthalt starten</h1>

    <form action="{{ route('stays.store') }}" method="POST">
        @csrf

        <div style="margin-top: 14px; max-width: 520px;">
            <label for="horse_id" style="display:block; margin-bottom:6px;">Pferd</label>

            <select id="horse_id" name="horse_id" class="btn" style="display:block; width:100%; padding:10px 12px; border-radius:10px;">
                <option value="">Bitte wählen…</option>
                @foreach ($horses as $horse)
                    <option value="{{ $horse->id }}" {{ (string)old('horse_id') === (string)$horse->id ? 'selected' : '' }}>
                        ID {{ $horse->id }} – {{ $horse->name }}
                    </option>
                @endforeach
            </select>

            @error('horse_id')
                <div style="margin-top:8px; color:#c00; font-weight:700;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 16px;">
            <button type="submit" class="btn">Starten</button>
        </div>
    </form>

    <div class="bottom-bar" style="margin-top:16px;">
        <a href="{{ route('stays.index') }}" class="btn"> Zurück zu den Aufenthalten</a>
    </div>
@endsection
