@extends('layouts.app')

@section('title', 'STALLUM')

@section('content')
    <div class="wrap">
        <div class="title">STALLUM</div>

        <div class="grid">
            <a class="card" href="{{ url('/horses') }}">
                <h3>Pferde-Datenbank</h3>
                <p>Liste, Bearbeiten, Löschen, Hinzufügen</p>
            </a>

            <a class="card" href="{{ url('/stays') }}">
                <h3>Aufenthaltsübersicht</h3>
                <p>Tracking: Start/Ende, Dauer, Übersicht</p>
            </a>
        </div>
    </div>
@endsection
