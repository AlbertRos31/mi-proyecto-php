@extends('layouts.app')

@section('title', 'Listado de Notas')

@section('content')
    <h2>Listado de Notas</h2>

    @forelse ($notes as $note)
        <article>
            <h3>
                <a href="{{ route('note.show', $note->id) }}">{{ $note->title }}</a>
            </h3>
            <p>{{ $note->description }}</p>
            <small>
                Fecha: {{ $note->deadline?->format('Y-m-d') ?? 'Sin fecha' }}
            </small>
            <a href="{{ route('note.edit', $note->id) }}">Editar</a>
            <form action="{{ route('note.destroy', $note->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
            </form>
        </article>
    @empty
        <p>No hay notas disponibles.</p>
    @endforelse
@endsection