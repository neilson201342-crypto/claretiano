@extends('layouts.app')

@section('content')
<h2>Editar Município</h2>

<form action="{{ route('municipios.update', $municipio) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nome do Município</label>
        <input type="text" name="nome" value="{{ $municipio->nome }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">UF</label>
        <select name="uf_id" class="form-select">
            @foreach($ufs as $uf)
                <option value="{{ $uf->id }}" 
                    {{ $municipio->uf_id == $uf->id ? 'selected' : '' }}>
                    {{ $uf->sigla }} - {{ $uf->nome }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">Atualizar</button>
    <a href="{{ route('municipios.index') }}" class="btn btn-secondary">Voltar</a>
</form>
@endsection