<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Respuesta;
use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    public function index()
    {
        $encuesta = Encuesta::where('estado', true)->first();

        return view('index', compact('encuesta'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'p1' => 'required|string|in:Excelente,Buena,Regular,Mala',
            'p2' => 'required|string|in:Excelente,Buena,Regular,Mala',
            'p3' => 'required|string|in:Excelente,Buena,Regular,Mala',
            'p4' => 'required|string|in:Muy satisfecho,Satisfecho,Poco satisfecho,Insatisfecho',
            'p5' => 'required|string|in:Si,Parcialmente,No',
            'p6' => 'required|string|in:Si,No',
            'p7' => 'required|string|in:Definitivamente si,Probablemente si,Probablemente no,Definitivamente no',
            'p8' => 'required|string|in:Si,No,No estoy seguro',
        ]);

        $encuesta = Encuesta::where('estado', true)->first();

        if (!$encuesta) {
            return back()->withInput()->with('error', 'No hay una encuesta activa en este momento.');
        }

        Respuesta::create(array_merge(
            ['encuesta_id' => $encuesta->id],
            $validated
        ));

        return redirect()->route('gracias');
    }
}
