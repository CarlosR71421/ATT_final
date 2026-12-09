<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use Illuminate\Http\Request;

class Invent_controller extends Controller
{
    public function index()
    {
        $inventarios = Inventario::latest()->paginate(10);

        return view('Inv.index', compact('inventarios'));
    }

    public function create()
    {
        $inventario = new Inventario();

        return view('Inv.crear', compact('inventario'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Inventario::create($datos);

        return redirect()
            ->route('inventarios.index')
            ->with('success', 'Producto registrado.');
    }

    public function show(Inventario $inventario)
    {
        return view('Inv.mostrar', compact('inventario'));
    }

    public function edit(Inventario $inventario)
    {
        return view('Inv.editar', compact('inventario'));
    }

    public function update(Request $request, Inventario $inventario)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $inventario->update($datos);

        return redirect()
            ->route('inventarios.index')
            ->with('success', 'Información del producto actualizada.');
    }

    public function destroy(Inventario $inventario)
    {
        $inventario->delete();

        return redirect()
            ->route('inventarios.index')
            ->with('success', 'Producto eliminado.');
    }
}