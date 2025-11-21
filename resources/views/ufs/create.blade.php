@extends('layouts.app')

@section('content')
<h2>Cadastrar Nova UF</h2>

<form action="{{ route('ufs.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Sigla</label>
        <input type="text" name="sigla" class="form-control" placeholder="Ex: RR">
    </div>

    <div class="mb-3">
        <label class="form-label">Nome do Estado</label>
        <input type="text" name="nome" class="form-control" placeholder="Ex: Roraima">
    </div>

    <button class="btn btn-success">Salvar</button>
    <a href="{{ route('ufs.index') }}" class="btn btn-secondary">Voltar</a>
</form>
@endsection