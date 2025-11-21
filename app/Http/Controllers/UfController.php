<?php

namespace App\Http\Controllers;

use App\Models\Uf;
use Illuminate\Http\Request;

class UfController extends Controller
{
    public function index()
    {
        $ufs = Uf::all();
        return view('ufs.index', compact('ufs'));
    }

    public function create()
    {
        return view('ufs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'sigla' => 'required|max:2|unique:ufs',
            'nome'  => 'required|max:50',
        ]);

        Uf::create($request->all());

        return redirect()->route('ufs.index')->with('success', 'UF cadastrada com sucesso!');
    }

    public function edit(Uf $uf)
    {
        return view('ufs.edit', compact('uf'));
    }

    public function update(Request $request, Uf $uf)
    {
        $request->validate([
            'sigla' => "required|max:2|unique:ufs,sigla,{$uf->id}",
            'nome'  => 'required|max:50',
        ]);

        $uf->update($request->all());

        return redirect()->route('ufs.index')->with('success', 'UF atualizada!');
    }

    public function destroy(Uf $uf)
    {
        $uf->delete();

        return redirect()->route('ufs.index')->with('success', 'UF excluída!');
    }
}