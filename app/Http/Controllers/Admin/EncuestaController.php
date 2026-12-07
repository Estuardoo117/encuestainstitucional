<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Encuesta;
use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    public function index()
    {
        $encuestas = Encuesta::orderBy('anio', 'desc')->get();

        return view('admin.encuestas.index', compact('encuestas'));
    }

    public function create()
    {
        return view('admin.encuestas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anio' => ['required', 'integer', 'min:2020', 'max:2100', 'unique:encuestas,anio'],
        ], [
            'anio.required' => 'El año es obligatorio.',
            'anio.integer' => 'El año debe ser un número.',
            'anio.min' => 'El año no es válido.',
            'anio.max' => 'El año no es válido.',
            'anio.unique' => 'Ya existe una encuesta para ese año.',
        ]);

        Encuesta::create([
            'anio' => $validated['anio'],
            'estado' => false,
        ]);

        return redirect()
            ->route('admin.encuestas.index')
            ->with('success', 'La encuesta fue creada correctamente. Puedes activarla desde la administración cuando esté disponible esa función.');
    }

    public function show(Encuesta $encuesta)
    {
        return view('admin.encuestas.show', compact('encuesta'));
    }

    public function edit(Encuesta $encuesta)
    {
        return redirect()->route('admin.encuestas.index');
    }

    public function update(Request $request, Encuesta $encuesta)
    {
        return redirect()->route('admin.encuestas.index');
    }

    public function destroy(Encuesta $encuesta)
    {
        $encuesta->delete();

        return redirect()
            ->route('admin.encuestas.index')
            ->with('success', 'La encuesta fue eliminada correctamente.');
    }
}
