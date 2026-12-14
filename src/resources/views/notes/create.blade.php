@extends('layouts.app')

@section('title', 'Crear Nueva Nota')

@section('content')
    <h2>Crear Nota</h2>

    <form action="{{ route('note.store') }}" method="POST">
        @csrf

        <label for="title">Título:</label>
        <input id="title" type="text" name="title" required>

        <label for="description">Descripción:</label>
        <textarea id="description" name="description" required></textarea>

        <label for="deadline">Fecha:</label>
        <input id="deadline" type="date" name="deadline">

        <label for="done">Completada:</label>
        <input id="done" type="checkbox" name="done" value="1">

        <button type="submit">Guardar</button>
        <a href="{{ route('note.index') }}">Cancelar</a>
    </form>
@endsection