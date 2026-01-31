@extends('layouts.app')

@section('title', 'Aufenthaltsbericht')

@section('content')
<h1>Pferd: {{ $horse->name }} – Aufenthaltsbericht</h1>

<p class="meta">Arbeitsbereich – Aufenthaltsbericht dieses Pferdes</p>

<form class="no-print" method="GET" action="{{ route('horses.report', $horse) }}">
    <div class="row" style="align-items:flex-end;">
        <div class="field" style="display:flex; flex-direction:column; gap:6px;">
            <label for="from">Von</label>
            <input
                type="datetime-local"
                id="from"
                name="from"
                value="{{ $from ? \Carbon\Carbon::parse($from)->format('Y-m-d\TH:i') : '' }}"
            >
        </div>

        <div class="field" style="display:flex; flex-direction:column; gap:6px;">
            <label for="to">Bis</label>
            <input
                type="datetime-local"
                id="to"
                name="to"
                value="{{ $to ? \Carbon\Carbon::parse($to)->format('Y-m-d\TH:i') : '' }}"
            >
        </div>

        <div class="field" style="display:flex; flex-direction:column; gap:6px;">
            <label>&nbsp;</label>
            <div class="btn-group" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                <button class="btn" type="submit">Bericht anzeigen</button>
                <button type="button" class="btn" onclick="window.print()">Drucken</button>
            </div>
        </div>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>Start</th>
            <th>Ende</th>
            <th>Dauer</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $row)
            @php
                $seconds = (int) $row['seconds'];
                $h = intdiv($seconds, 3600);
                $m = intdiv($seconds % 3600, 60);
            @endphp
            <tr>
                <td>{{ $row['start']->format('d.m.Y H:i') }}</td>
                <td>{{ $row['end'] ? $row['end']->format('d.m.Y H:i') : '—' }}</td>
                <td>{{ sprintf('%02d:%02d', $h, $m) }}</td>
                <td>{{ $row['is_active'] ? 'Aktiv' : 'Beendet' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">—</td>
            </tr>
        @endforelse
    </tbody>
</table>

@php
    $total = (int) $totalSeconds;
    $th = intdiv($total, 3600);
    $tm = intdiv($total % 3600, 60);
@endphp

<div style="margin-top:14px; padding:12px; border:1px solid #ccc; border-radius:10px; display:inline-block;">
    Gesamtdauer: {{ sprintf('%02d:%02d', $th, $tm) }}
</div>

<div class="bottom-bar no-print">
    <a class="btn" href="{{ route('horses.index') }}">Zurück zur Pferdeübersicht</a>
</div>
@endsection
