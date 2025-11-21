@extends('layouts.app')

@section('content')
<h2>Cadastrar Município</h2>

<form action="{{ route('municipios.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nome do Município</label>
        <input type="text" name="nome" class="form-control" placeholder="Ex: Boa Vista">
    </div>

    <div class="mb-3">
        <label class="form-label">UF</label>
        <select name="uf_id" class="form-select">
            <option value="">Selecione</option>
            @foreach($ufs as $uf)
                <option value="{{ $uf->id }}">{{ $uf->sigla }} - {{ $uf->nome }}</option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">Salvar</button>
    <a href="{{ route('municipios.index') }}" class="btn btn-secondary">Voltar</a>
</form>
@endsection