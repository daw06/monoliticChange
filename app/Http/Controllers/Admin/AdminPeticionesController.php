<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPeticionesController extends Controller
{
    public function index(){
        $peticiones = Peticione::paginate(5);
        return view('admin.peticiones.index', compact('peticiones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required',
            'categoria'    => 'required|exists:categorias,id',
            'files.*'      => 'image|max:5120',
        ]);

        try {
            $categoria = Categoria::findOrFail($request->input('categoria'));

            $peticion = new Peticione($request->only('titulo', 'descripcion', 'destinatario'));
            $peticion->categoria()->associate($categoria);
            $peticion->user()->associate(Auth::user());
            $peticion->firmantes = 0;
            $peticion->estado = 'pendiente';
            $peticion->save();

            // Guardar las imágenes en public/peticiones
            foreach ($request->file('files', []) as $i => $file) {
                $fileName = time() . '_' . $i . '_' . $file->getClientOriginalName();
                $file->move(public_path('peticiones'), $fileName);

                File::create([
                    'name'         => $fileName,
                    'file_path'    => 'peticiones/' . $fileName,
                    'peticione_id' => $peticion->id,
                ]);
            }
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('admin.peticiones.index')->with('success', 'Petición creada');
    }

    public function create(Request $request){
        try {
            $categorias = Categoria::orderBy('nombre')->get();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return view('admin.peticiones.create', compact('categorias'));
    }

    public function show(Request $request, $id)
    {
        try {
            $peticion = Peticione::with('categoria', 'user', 'files')->findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('admin.peticiones.show', compact('peticion'));
    }

    public function edit(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $categorias = Categoria::orderBy('nombre')->get();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('admin.peticiones.edit', compact('peticion', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required',
            'categoria'    => 'required|exists:categorias,id',
            'files.*'      => 'image|max:5120',
        ]);

        try {
            $peticion = Peticione::findOrFail($id);
            $categoria = Categoria::findOrFail($request->input('categoria'));

            $peticion->fill($request->only('titulo', 'descripcion', 'destinatario'));
            $peticion->categoria()->associate($categoria);
            $peticion->save();

            // Si se suben imágenes nuevas, sustituyen a las anteriores
            if ($request->hasFile('files')) {
                foreach ($peticion->files as $file) {
                    $ruta = public_path('peticiones/' . $file->name);
                    if (is_file($ruta)) {
                        unlink($ruta);
                    }
                    $file->delete();
                }

                foreach ($request->file('files') as $i => $file) {
                    $fileName = time() . '_' . $i . '_' . $file->getClientOriginalName();
                    $file->move(public_path('peticiones'), $fileName);

                    File::create([
                        'name'         => $fileName,
                        'file_path'    => 'peticiones/' . $fileName,
                        'peticione_id' => $peticion->id,
                    ]);
                }
            }
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('admin.peticiones.index')->with('success', 'Petición actualizada');
    }

    public function delete(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);

            // Si la petición está firmada no se puede borrar
            if ($peticion->firmas()->count() > 0) {
                return back()->withError('No se puede borrar una petición que ya está firmada');
            }

            foreach ($peticion->files as $file) {
                $ruta = public_path('peticiones/' . $file->name);
                if ($file->name && is_file($ruta)) {
                    unlink($ruta);
                }
                $file->delete();
            }

            $peticion->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return redirect()->route('admin.peticiones.index')->with('success', 'Petición borrada');
    }

    public function cambiarEstado(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $peticion->estado = $peticion->estado == 'aceptada' ? 'pendiente' : 'aceptada';
            $peticion->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return back()->with('success', 'Estado cambiado');
    }
}
