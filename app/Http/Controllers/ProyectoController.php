<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Http\Requests\StoreProyectRequest;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    // GET /api/proyectos
    public function index()
    {
        return response()->json(Proyecto::all(), 200);
    }

    // POST /api/proyectos
    public function store(StoreProyectRequest $request)
    {
        $proyecto = Proyecto::create($request->validated());

        return response()->json([
            'message' => 'Proyecto creado con éxito',
            'proyecto' => $proyecto
        ], 201);
    }
}