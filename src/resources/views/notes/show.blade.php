@extends('layouts.app')

@section('title', 'Detalle de Nota')

@section('content')
    <h2>{{ $note->title }}</h2>
    <p>{{ $note->description }}</p>
    <p>Fecha: {{ $note->deadline?->format('Y-m-d') ?? 'Sin fecha' }}</p>
    <p>Completada: {{ $note->done ? 'Sí' : 'No' }}</p>
    <a href="{{ route('note.index') }}">Volver al listado</a>
@endsection