<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class LugarController extends Controller
{
    private function getLugaresData(): array
    {
        $path = storage_path('app/lugares.json');
        
        if (!File::exists($path)) {
            return [];
        }

        $content = File::get($path);
        return json_decode($content, true) ?? [];
    }

    public function index()
    {
        $lugares = $this->getLugaresData();
        return view('lugares.index', compact('lugares'));
    }

    public function show($id)
    {
        $lugares = $this->getLugaresData();
        $lugar = collect($lugares)->firstWhere('id', (int) $id);

        if (!$lugar) {
            abort(404, 'Lugar turístico no encontrado.');
        }

        return view('lugares.show', compact('lugar'));
    }

    public function contacto(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email',
            'mensaje' => 'required|string|min:10',
        ]);

        return back()->with('exito', '¡Gracias por contactarnos! Tu consulta sobre el destino ha sido enviada con éxito.');
    }
}