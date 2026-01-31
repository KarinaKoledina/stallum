@extends('layouts.app')

@section('title', 'Aufenthalt bearbeiten')

@section('content')
    <h1>Aufenthalt bearbeiten</h1>

    <p><strong>ID:</strong> {{ $stay->id }}</p>
    <p><strong>Pferd ID:</strong> {{ $stay->horse_id }}</p>
    <p><strong>Startzeit:</strong> {{ $stay->start_time?->format('Y-m-d H:i') ?? '—' }}</p>
    <p><strong>Endzeit:</strong> {{ $stay->end_time?->format('Y-m-d H:i') ?? '—' }}</p>

    <div class="actions-wide">
        @if (is_null($stay->end_time))
            <form action="{{ route('stays.update', $stay) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="btn">Aufenthalt jetzt beenden</button>
            </form>
        @endif

        <a href="{{ route('stays.index') }}" class="btn">← Zurück zu den Aufenthalten</a>
    </div>
@endsection
