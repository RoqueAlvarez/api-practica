<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    // Le indicamos explícitamente la tabla de XAMPP
    protected $table = 'libros';

    // ATENCIÓN AQUÍ: Esta es la lista blanca de campos permitidos para llenado masivo
    protected $fillable = [
        'titulo',
        'autor',
        'genero',
        'anio_publicacion',
    ];
}