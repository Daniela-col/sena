<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use Illuminate\Support\Facades\Validator; // Librería para validar en el servidor

class CategoriaController extends Controller
{
    // 1. Ver el listado de categorías
    public function index()
    {
        $datos = Categoria::all();
        return view('categorias.index', compact('datos'));
    }

    // 2. Ver el formulario de creación
    public function create()
    {
        return view('categorias.new');
    }

    // 3. Procesar y guardar la nueva categoría
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|max:50',
            'descripcion' => 'required|max:150',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        } else {
            Categoria::create($request->all());
            return redirect('categorias')->with('type', 'success')
                                         ->with('message', 'Registro creado exitosamente');
        }
    }

    // 4. Ver el formulario de edición con los datos actuales
    public function edit(string $id)
    {
        $datos = Categoria::find($id);
        return view('categorias.edit', compact('datos'));
    }

    // 5. Procesar y actualizar la categoría editada
    public function update(Request $request, Categoria $categoria)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|max:50',
            'descripcion' => 'required|max:150',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        } else {
            $categoria->update($request->all());
            return redirect('categorias')->with('type', 'warning')
                                         ->with('message', 'Registro actualizado exitosamente');
        }
    }

    // 6. NUEVO: Método destroy para eliminar registros (AQUÍ VA TU NUEVA IMAGEN)
    public function destroy(string $id)
    {
        Categoria::destroy($id);
        return redirect('categorias')->with('type', 'danger')
                                     ->with('message', 'El registro se eliminó');
    }
}