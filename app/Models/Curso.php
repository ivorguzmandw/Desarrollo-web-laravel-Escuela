<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


// Representa la tabla cursos en la base de datos escuela
class Curso extends Model
{
    use HasFactory;


    // metodo 1 usando $fillable para permitir la asignación masiva de los campos nombre, descripcion y categoria es la más recomendada ya que es más transparente
    protected $fillable = ['nombre', 'descripcion', 'categoria'];

    /* 
    // metodo 2 usando $guarded para proteger el campo _token de asignación masiva
    protected $guarded = ['_token'];
    */
}
