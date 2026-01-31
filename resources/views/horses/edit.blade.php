@extends('layouts.app')

@section('title', 'Pferd bearbeiten')

@section('content')
<h1>Pferd bearbeiten</h1>

@if ($errors->any())
    <div class="flash flash-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('horses.update', $horse) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Name</label>
    <input id="name" type="text" name="name" value="{{ old('name', $horse->name) }}">

    <label for="age">Alter</label>
    <input id="age" type="number" name="age" value="{{ old('age', $horse->age) }}">

    <label for="breed">Rasse</label>
    <input id="breed" type="text" name="breed" value="{{ old('breed', $horse->breed) }}">

    <div class="row">
        <button type="submit" class="btn">Speichern</button>
        <a href="{{ route('horses.index') }}" class="btn">Zurück zu den Pferden</a>
    </div>
</form>
@endsection
