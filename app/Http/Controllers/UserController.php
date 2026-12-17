<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function peticionesFirmadas(Request $request)
    {
        try {
            $peticiones = Auth::user()->firmas()
                ->with('categoria', 'user', 'files')
                ->orderBy('peticiones.created_at', 'desc')
                ->paginate(6);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return view('peticiones.peticionesfirmadas', compact('peticiones'));
    }
}
