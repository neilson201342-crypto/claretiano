@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4">Dashboard</h1>

    <div class="row">

        <!-- Card de UFs -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Unidades Federativas</h5>
                    <p class="card-text">Gerencie os estados cadastrados no sistema.</p>
                    <a href="{{ route('ufs.index') }}" class="btn btn-primary">Acessar UFs</a>
                </div>
            </div>
        </div>

        <!-- Card de Municípios -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Municípios</h5>
                    <p class="card-text">Controle e visualize os municípios cadastrados.</p>
                    <a href="{{ route('municipios.index') }}" class="btn btn-primary">Acessar Municípios</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection