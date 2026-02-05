@extends('layouts.app')

@section('title', 'STALLUM')

@section('content')
<div class="page-home">
    <div class="wrap">

        <div class="title-group">
            <div class="title">STALLUM</div>
            <div class="subtitle">Stable Management System</div>
        </div>

        <div class="grid">
            <a class="card" href="{{ url('/horses') }}">
                <h3>Pferde</h3>
                <p>Stammdaten, Status, Notizen</p>
            </a>

            <a class="card" href="{{ url('/stays') }}">
                <h3>Aufenthalte</h3>
                <p>Start, Ende und Verlauf</p>
            </a>
        </div>

    </div>
</div>
@endsection
