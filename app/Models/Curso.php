<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


// Representa la tabla cursos en la base de datos escuela
class Curso extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'categoria'];
}
