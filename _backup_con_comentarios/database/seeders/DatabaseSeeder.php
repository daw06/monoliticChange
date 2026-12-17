<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categorias = collect(['Medio ambiente', 'Educación', 'Sanidad', 'Animales'])
            ->map(fn ($nombre) => Categoria::create(['nombre' => $nombre]));

        $datos = [
            ['Más carriles bici en Logroño', 'Pedimos ampliar la red de carriles bici de la ciudad.', 'Ayuntamiento de Logroño', 0, 'carril-bici.jpg', 'https://images.unsplash.com/photo-1763041821558-71301407ded8'],
            ['Comedor escolar gratuito', 'Queremos comedor gratuito en todos los colegios públicos.', 'Gobierno de La Rioja', 1, 'comedor-escolar.jpg', 'https://images.unsplash.com/photo-1588075592806-bbe6da990469'],
            ['Más médicos en atención primaria', 'Las listas de espera en los centros de salud son demasiado largas.', 'Consejería de Salud', 2, 'medicos-atencion-primaria.jpg', 'https://images.unsplash.com/photo-1758691462863-9e1b8a863140'],
        ];

        foreach ($datos as [$titulo, $descripcion, $destinatario, $cat, $foto, $url]) {
            $peticion = new Peticione([
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'destinatario' => $destinatario,
                'firmantes' => 0,
                'estado' => 'pendiente',
            ]);
            $peticion->user()->associate($user);
            $peticion->categoria()->associate($categorias[$cat]);
            $peticion->save();

            File::create(['name' => $foto, 'file_path' => $url, 'peticione_id' => $peticion->id]);
        }
    }
}
