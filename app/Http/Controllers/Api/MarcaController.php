<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{

    public function index(Request $request)
    {
        $query = Marca::query();
        if ($request->has('search') && $request->search !== '') {
            $searchTerm = trim($request->input('search'));
            $query->where('nombre', 'like', '%' . $searchTerm . '%');
        }
        $marcas = $query->paginate(10);
        return response()->json($marcas);


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|unique:marcas,nombre|max:255'
            ]);

            $marca = Marca::create($request->only('nombre', 'estado'));

            return response()->json([
                'message' => 'Marca creada exitosamente',
                'data' => $marca
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error inesperado al crear la marca',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function show(Marca $marca)
    {
        return response()->json($marca);
    }


    public function update(Request $request, Marca $marca)
    {
        try {
            $request->validate([
                'nombre' => 'required|unique:marcas,nombre,' . $marca->id . '|max:255'
            ]);

            $marca->update($request->only('nombre', 'estado'));

            return response()->json([
                'message' => 'Marca actualizada con éxito',
                'marca' => $marca
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Error de validación',
                'errors' => $e->errors(),
            ], 422);
        }
    }


    public function destroy(Marca $marca)
    {
        $marca->delete();
        return response()->json([
            'message' => 'Marca eliminada con éxito'
        ]);
    }
}
