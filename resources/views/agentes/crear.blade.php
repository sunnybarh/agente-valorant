@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Agente</h1>
    <form action="{{ route('agentes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}">
            @error('nombre') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Rol</label>
            <input type="text" name="rol" class="form-control" value="{{ old('rol') }}">
            @error('rol') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Habilidad</label>
            <textarea name="habilidad" class="form-control">{{ old('habilidad') }}</textarea>
            @error('habilidad') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
@endsection

