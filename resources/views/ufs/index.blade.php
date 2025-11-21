@extends('layouts.app')

@section('content')
<h2>Lista de UFs</h2>

<a href="{{ route('ufs.create') }}" class="btn btn-primary mb-3">Cadastrar Nova UF</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Sigla</th>
            <th>Nome</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ufs as $uf)
            <tr>
                <td>{{ $uf->id }}</td>
                <td>{{ $uf->sigla }}</td>
                <td>{{ $uf->nome }}</td>
                <td>
                    <a href="{{ route('ufs.edit', $uf) }}" class="btn btn-warning btn-sm">Editar</a>

                    <form action="{{ route('ufs.destroy', $uf) }}" 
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