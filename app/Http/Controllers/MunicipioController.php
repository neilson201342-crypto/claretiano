<?php

namespace App\Http\Controllers;

use App\Models\Municipio;
use App\Models\Uf;
use Illuminate\Http\Request;

class MunicipioController extends Controller
{
    public function index()
    {
        $municipios = Municipio::with('uf')->get();
        return view('municipios.index', compact('municipios'));
    }

    public function create()
    {
        $ufs = Uf::all();
        return view('municipios.create', compact('ufs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:100',
            'uf_id' => 'required|exists:ufs,id',
        ]);

        Municipio::create($request->all());

        return redirect()->route('municipios.index')->with('success', 'Município cadastrado com sucesso!');
    }

    public function edit(Municipio $municipio)
    {
        $ufs = Uf::all();
        return view('municipios.edit', compact('municipio', 'ufs'));
    }

    public function update(Request $request, Municipio $municipio)
    {
        $request->validate([
            'nome' => 'required|max:100',
            'uf_id' => 'required|exists:ufs,id',
        ]);

        $municipio->update($request->all());

        return redirect()->route('municipios.index')->with('success', 'Município atualizado com sucesso!');
    }

    public function destroy(Municipio $municipio)
    {
        $municipio->delete();

        return redirect()->route('municipios.index')->with('success', 'Município excluído!');
    }
}