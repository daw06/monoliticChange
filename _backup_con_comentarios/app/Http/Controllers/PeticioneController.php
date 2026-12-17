<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class PeticioneController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }

    public function index(Request $request)
    {
        try {
            $peticiones = Peticione::with('categoria', 'user', 'files')
                ->when($request->q, fn ($query, $q) => $query->where('titulo', 'like', "%{$q}%"))
                ->when($request->categoria, fn ($query, $id) => $query->where('categoria_id', $id))
                ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
                ->orderBy('created_at', 'desc')
                ->paginate(6)
                ->withQueryString();

            $categorias = Categoria::orderBy('nombre')->get();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return view('peticiones.index', compact('peticiones', 'categorias'));
    }

    public function show(Request $request, $id)
    {
        try {
            $peticion = Peticione::with('categoria', 'user', 'files')->findOrFail($id);

            $firmada = Auth::check() && $peticion->firmas()->where('users.id', Auth::id())->exists();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return view('peticiones.show', compact('peticion', 'firmada'));
    }

    public function listMine(Request $request)
    {
        try {
            $peticiones = Peticione::with('categoria', 'user', 'files')
                ->where('user_id', Auth::user()->id)
                ->orderBy('created_at', 'desc')
                ->paginate(6);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return view('peticiones.mispeticiones', compact('peticiones'));
    }

    public function peticionesFirmadas(Request $request)
    {
        try {
            // Peticiones que ha firmado el usuario (tabla peticione_user),
            // de la firmada más recientemente a la más antigua
            $peticiones = Auth::user()->firmas()
                ->with('categoria', 'user', 'files')
                ->orderByPivot('created_at', 'desc')
                ->paginate(6);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return view('peticiones.peticionesfirmadas', compact('peticiones'));
    }

    public function firmar(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $user = Auth::user();
            $firmas = $peticion->firmas;
            foreach ($firmas as $firma) {
                if ($firma->id == $user->id) {
                    return back()->withError('Ya has firmado esta petición')->withInput();
                }
            }
            $user_id = [$user->id];
            $peticion->firmas()->attach($user_id);
            $peticion->firmantes = $peticion->firmantes + 1;
            $peticion->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->back()->with('success', '¡Gracias por firmar la petición!');
    }

    public function create(Request $request)
    {
        try {
            $categorias = Categoria::orderBy('nombre')->get();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return view('peticiones.edit-add', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required',
            'categoria'    => 'required|exists:categorias,id',
            'files'        => 'nullable|array|max:10',
            'files.*'      => 'image|max:5120',
        ]);

        $input = $request->all();

        try {
            $categoria = Categoria::findOrFail($input['categoria']);
            $user = Auth::user();
            $peticion = new Peticione($input);
            $peticion->categoria()->associate($categoria);
            $peticion->user()->associate($user);

            $peticion->firmantes = 0;
            $peticion->estado = 'pendiente';

            $res = $peticion->save();
            if ($res) {
                // Las imágenes son opcionales: solo se suben si el usuario ha elegido alguna
                if ($request->hasFile('files') && !$this->fileUpload($request, $peticion->id)) {
                    return back()->withError('Error subiendo las imágenes')->withInput();
                }
                return redirect()->route('peticiones.mine')->with('success', 'Petición creada. Está pendiente de revisión.');
            }
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return back()->withError('Error creando la peticion')->withInput();
    }

    public function edit(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            if ($peticion->user_id !== Auth::id()) {
                return redirect()->route('peticiones.mine')->withError('Solo puedes editar tus propias peticiones');
            }
            $categorias = Categoria::orderBy('nombre')->get();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return view('peticiones.edit-add', compact('peticion', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo'       => 'required|max:255',
            'descripcion'  => 'required',
            'destinatario' => 'required',
            'categoria'    => 'required|exists:categorias,id',
            'files'        => 'nullable|array|max:10',
            'files.*'      => 'image|max:5120',
        ]);

        try {
            $peticion = Peticione::findOrFail($id);
            if ($peticion->user_id !== Auth::id()) {
                return redirect()->route('peticiones.mine')->withError('Solo puedes editar tus propias peticiones');
            }

            $categoria = Categoria::findOrFail($request->input('categoria'));
            $peticion->fill($request->only('titulo', 'descripcion', 'destinatario'));
            $peticion->categoria()->associate($categoria);
            $peticion->save();

            // Si se suben imágenes nuevas, sustituyen a las anteriores
            if ($request->hasFile('files')) {
                $this->borrarArchivos($peticion);
                if (!$this->fileUpload($request, $peticion->id)) {
                    return back()->withError('Error subiendo las imágenes')->withInput();
                }
            }
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('peticiones.mine')->with('success', 'Petición actualizada');
    }

    public function delete(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            if ($peticion->user_id !== Auth::id()) {
                return redirect()->route('peticiones.mine')->withError('Solo puedes borrar tus propias peticiones');
            }

            $this->borrarArchivos($peticion);
            $peticion->firmas()->detach();
            $peticion->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('peticiones.mine')->with('success', 'Petición borrada');
    }

    public function fileUpload(Request $request, $peticione_id = null)
    {
        // Recorre todas las imágenes enviadas en el campo files[]
        $files = $request->file('files', []);
        foreach ($files as $i => $file) {
            if (!$file || !$file->isValid()) {
                return false;
            }

            $fileName = time() . '_' . $i . '_' . $file->getClientOriginalName();
            $file->move(public_path('peticiones'), $fileName);

            $fileModel = new File();
            $fileModel->name = $fileName;
            $fileModel->file_path = 'peticiones/' . $fileName;
            $fileModel->peticione_id = $peticione_id;

            if (!$fileModel->save()) {
                return false;
            }
        }

        return true;
    }

    private function borrarArchivos(Peticione $peticion): void
    {
        foreach ($peticion->files as $file) {
            $ruta = public_path('peticiones/' . $file->name);
            if ($file->name && is_file($ruta)) {
                unlink($ruta);
            }
            $file->delete();
        }
    }
}
