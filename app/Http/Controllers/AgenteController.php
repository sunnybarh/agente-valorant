<?php


namespace App\Http\Controllers;

use App\Models\Agente;
use Illuminate\Http\Request;

class AgenteController extends Controller
{
    public function index()
    {
        $agentes = Agente::all();
        return view('agentes.index', compact('agentes'));
    }

    public function create()
    {
        return view('agentes.crear');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:agentes,nombre',
            'rol' => 'required',
            'habilidad' => 'required',
        ]);

        Agente::create($request->all());

        return redirect()->route('agentes.index')->with('success', 'Agente creado correctamente.');
    }

    public function edit(Agente $agente)
    {
        return view('agentes.editar', compact('agente'));
    }

    public function update(Request $request, Agente $agente)
    {
        $request->validate([
            'nombre' => 'required|unique:agentes,nombre,' . $agente->id,
            'rol' => 'required',
            'habilidad' => 'required',
        ]);

        $agente->update($request->all());

        return redirect()->route('agentes.index')->with('success', 'Agente actualizado correctamente.');
    }

    public function destroy(Agente $agente)
    {
        $agente->delete();
        return redirect()->route('agentes.index')->with('success', 'Agente eliminado correctamente.');
    }
}
