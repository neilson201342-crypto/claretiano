@extends('layouts.app')

@section('content')
<h2>Editar UF</h2>

<form action="{{ route('ufs.update', $uf) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Sigla</label>
        <input type="text" name="sigla" class="form-control" value="{{ $uf->sigla }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Nome do Estado</label>
        <input type="text" name="nome" class="form-control" value="{{ $uf->nome }}">
    </div>

    <button class="btn btn-success">Atualizar</button>
    <a href="{{ route('ufs.index') }}" class="btn btn-secondary">Voltar</a>
</form>
@endsection