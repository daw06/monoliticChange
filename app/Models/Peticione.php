<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peticione extends Model
{
    use HasFactory;

    public const OBJETIVO_FIRMAS = 300000;

    protected $fillable = ['titulo', 'descripcion', 'destinatario', 'firmantes', 'estado'];

    public const FOTOS_CATEGORIA = [
        'Medio ambiente' => 'https://images.unsplash.com/photo-1721253341528-68effd199024',
        'Educación'      => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b',
        'Sanidad'        => 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7',
        'Animales'       => 'https://images.unsplash.com/photo-1720705313994-12cd7930da3c',
    ];

    public function imagenUrl(int $ancho = 600, int $alto = 400): ?string
    {
        $file = $this->files->first();
        $url = null;

        if ($file && $file->file_path && str_starts_with($file->file_path, 'http')) {
            $url = $file->file_path;
        } elseif ($file && $file->name) {
            return asset('peticiones/' . $file->name);
        } elseif ($this->categoria) {
            $url = self::FOTOS_CATEGORIA[$this->categoria->nombre] ?? null;
        }

        if ($url && str_contains($url, 'images.unsplash.com')) {
            $url = strtok($url, '?') . "?auto=format&fit=crop&w={$ancho}&h={$alto}&q=70";
        }

        return $url;
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function firmas()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    // Devuelve las URLs de todas las imágenes de la petición
    public function imagenesUrls(): array
    {
        $urls = [];
        foreach ($this->files as $file) {
            if ($file->file_path && str_starts_with($file->file_path, 'http')) {
                $urls[] = $file->file_path;
            } elseif ($file->name) {
                $urls[] = asset('peticiones/' . $file->name);
            }
        }
        return $urls;
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }
}
