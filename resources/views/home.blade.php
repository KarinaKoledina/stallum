@extends('layouts.app')

@section('title', 'STALLUM')

@section('content')
<style>
    .wrap {
        max-width: 900px;
        margin: 40px auto;
        font-family: Arial, sans-serif;
        color: #111;
    }

    .title {
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 24px;
        letter-spacing: 1px;
    }

    .grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    @media (max-width: 700px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }

    .card {
        display: block;
        border: 1px solid #222;
        border-radius: 16px;
        padding: 20px;
        text-decoration: none;
        color: #111;
        background: #fff;
    }

    .card:hover {
        background: #f2f2f2;
    }

    .card h3 {
        margin: 0 0 8px;
        font-size: 20px;
    }

    .card p {
        margin: 0;
        color: #444;
        line-height: 1.4;
    }
</style>

<div class="wrap">
    <div class="title">STALLUM</div>

    <div class="grid">
        <a class="card" href="/horses">
            <h3>Pferde-Datenbank</h3>
            <p>Liste, Bearbeiten, Löschen, Hinzufügen</p>
        </a>

        <a class="card" href="/stays">
            <h3>Aufenthaltsübersicht</h3>
            <p>Tracking: Start/Ende, Dauer, Übersicht</p>
        </a>
    </div>
</div>
@endsection
