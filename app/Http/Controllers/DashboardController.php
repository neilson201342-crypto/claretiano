<?php

namespace App\Http\Controllers;

use App\Models\Uf;
use App\Models\Municipio;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Quantidade total de UFs
        $totalUfs = Uf::count();

        // Quantidade total de Municípios
        $totalMunicipios = Municipio::count();

        // Últimas 5 UFs cadastradas
        $ufsRecentes = Uf::orderBy('id', 'desc')->take(5)->get();

        // Últimos 5 Municípios cadastrados (com UF relacionada)
        $municipiosRecentes = Municipio::with('uf')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalUfs',
            'totalMunicipios',
            'ufsRecentes',
            'municipiosRecentes'
        ));
    }
}