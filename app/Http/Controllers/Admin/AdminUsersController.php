<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUsersController extends Controller
{
    public function index(){
        $users = User::paginate(5);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.edit-add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:1,2',
        ]);

        try {
            $user = new User($request->only('name', 'email'));
            $user->password = Hash::make($request->input('password'));
            $user->role = $request->input('role');
            $user->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('admin.users.index')->with('success', 'Usuario creado');
    }

    public function edit($id)
    {
        try {
            $user = User::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return view('admin.users.edit-add', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required|in:1,2',
        ]);

        try {
            $user = User::findOrFail($id);
            $user->fill($request->only('name', 'email'));
            $user->role = $request->input('role');
            if ($request->filled('password')) {
                $user->password = Hash::make($request->input('password'));
            }
            $user->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado');
    }

    public function delete($id)
    {
        try {
            $user = User::findOrFail($id);

            // Solo se puede borrar si no ha firmado peticiones
            if ($user->firmas()->count() > 0) {
                return back()->withError('No se puede borrar un usuario que ha firmado peticiones');
            }
            // Tampoco si ha creado peticiones (daría error de integridad referencial)
            if ($user->peticiones()->count() > 0) {
                return back()->withError('No se puede borrar un usuario que ha creado peticiones');
            }

            $user->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }

        return redirect()->route('admin.users.index')->with('success', 'Usuario borrado');
    }
}
