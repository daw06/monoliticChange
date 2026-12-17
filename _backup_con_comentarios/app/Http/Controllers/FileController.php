<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function show(Request $request, $id)
    {
        try {
            $file = File::findOrFail($id);
            $ruta = public_path('peticiones/' . $file->name);
            if (!$file->name || !is_file($ruta)) {
                abort(404);
            }
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        return response()->file($ruta);
    }
}
