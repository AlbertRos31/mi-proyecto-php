@extends('layouts.app')

@section('title', 'Editar Nota')

@section('content')
    <h2>Editar Nota</h2>

    <form action="{{ route('note.update', $note->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Título:</label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ $note->title }}"
            required
        >

        <label for="description">Descripción:</label>
        <textarea id="description" name="description" required>{{ $note->description }}</textarea>

        <label for="deadline">Fecha:</label>
        <input
            id="deadline"
            type="date"
            name="deadline"
            value="{{ $note->deadline?->format('Y-m-d') }}"
        >

        <label for="done">Completada:</label>
        <input
            id="done"
            type="checkbox"
            name="done"
            value="1"
            {{ $note->done ? 'checked' : '' }}
        >

        <button type="submit">Actualizar</button>
        <a href="{{ route('note.index') }}">Cancelar</a>
    </form>
@endsection