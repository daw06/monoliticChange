<?php

namespace App\Http\Controllers;

use App\Models\Peticione;

class PageController extends Controller
{
    public function home()
    {
        try {
            $destacadas = Peticione::with('categoria', 'files')
                ->orderByDesc('firmantes')
                ->take(3)
                ->get();
        } catch (\Exception $exception) {
            $destacadas = collect();
            session()->now('error', $exception->getMessage());
        }

        return view('pages.home', compact('destacadas'));
    }
}
