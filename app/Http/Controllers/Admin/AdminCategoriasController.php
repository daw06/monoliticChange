<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminCategoriasController extends Controller
{
    public function index(){
        $categorias = Categoria::paginate(5);
        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.edit-add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
        ]);

        try {
            Categoria::create($request->only('nombre'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría creada');
    }

    public function edit($id)
    {
        try {
            $categoria = Categoria::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('admin.categorias.edit-add', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
        ]);

        try {
            $categoria = Categoria::findOrFail($id);
            $categoria->update($request->only('nombre'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría actualizada');
    }

    public function delete($id)
    {
        try {
            $categoria = Categoria::findOrFail($id);

            // No se puede borrar si tiene peticiones asociadas
            if ($categoria->peticiones()->count() > 0) {
                return back()->withError('No se puede borrar una categoría con peticiones asociadas');
            }

            $categoria->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría borrada');
    }
}
