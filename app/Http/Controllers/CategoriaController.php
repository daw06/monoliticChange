<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function show(Request $request, $id)
    {
        try {
            $categoria = Categoria::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('peticiones.index', ['categoria' => $categoria->id]);
    }
}
