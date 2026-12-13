<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


// Representa la tabla cursos en la base de datos escuela
class Curso extends Model
{
     use HasFactory;

     // forma 1 de hacer que se pueda hacer un insert masivo de datos en la tabla cursos.
     //protected $fillable = ['nombre', 'descripcion', 'categoria'];
}
