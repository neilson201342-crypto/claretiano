@extends('layouts.app')

@section('content')
<h2>Lista de Municípios</h2>

<a href="{{ route('municipios.create') }}" class="btn btn-primary mb-3">Cadastrar Município</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Município</th>
            <th>UF</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($municipios as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ $m->nome }}</td>
                <td>{{ $m->uf->sigla }}</td>
                <td>
                    <a href="{{ route('municipios.edit', $m) }}" class="btn btn-warning btn-sm">Editar</a>

                    <form action="{{ route('municipios.destroy', $m) }}" 
                          method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Excluir?')">
                            Excluir
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection