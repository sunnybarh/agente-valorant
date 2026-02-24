@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lista de Agentes</h1>
    <a href="{{ route('agentes.create') }}" class="btn btn-primary mb-3">Crear nuevo agente</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Rol</th>
                <th>Habilidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($agentes as $agente)
                <tr>
                    <td>{{ $agente->nombre }}</td>
                    <td>{{ $agente->rol }}</td>
                    <td>{{ $agente->habilidad }}</td>
                    <td>
                        <a href="{{ route('agentes.edit', $agente) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('agentes.destroy', $agente) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
