<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


// Representa la tabla cursos en la base de datos escuela la clase al se extendia de la clase Model de Laravel, lo que le permite interactuar con la base de datos y realizar operaciones como consultas, inserciones, actualizaciones y eliminaciones de registros en la tabla cursos. La clase Curso utiliza el trait HasFactory que es un trait   que proporciona métodos para crear instancias de modelos utilizando fábricas de datos, lo que facilita la generación de datos de prueba para pruebas unitarias y desarrollo.
class Curso extends Model
{

    // HasçFactory es un trait (trait_uses_recursive('Foo\Bar\Baz')) que proporciona métodos para crear instancias de modelos utilizando fábricas de datos, lo que facilita la generación de datos de prueba para pruebas unitarias y desarrollo. Al utilizar el trait HasFactory en la clase Curso, se habilita la funcionalidad de fábrica de datos para este modelo, lo que permite crear fácilmente instancias de cursos con datos falsos para pruebas y desarrollo.
    use HasFactory;

    // El atributo $fillable es un arreglo que define los campos que se pueden asignar de manera masiva (mass assignment) al crear o actualizar un registro en la base de datos. En este caso, los campos 'nombre', 'descripcion' y 'categoria' son los únicos que se pueden asignar de manera masiva al crear o actualizar un curso. Esto ayuda a proteger la aplicación contra ataques de asignación masiva, ya que solo los campos especificados en $fillable pueden ser modificados a través de solicitudes HTTP.
    protected $fillable = ['nombre', 'descripcion', 'categoria'];



    // El metodo getRouteKeyName() es un método que se utiliza para indicar qué campo del modelo se debe utilizar como clave de ruta en lugar del campo 'id' predeterminado. En este caso, se indica que la clave de ruta para el modelo Curso es el campo 'slug'. Esto permite que las rutas que utilizan el modelo Curso puedan utilizar el valor del campo 'slug' en lugar del valor del campo 'id' para identificar un curso específico. Por ejemplo, en lugar de acceder a un curso mediante su ID (por ejemplo, /cursos/1), se puede acceder a él mediante su slug (por ejemplo, /cursos/curso-de-laravel). Esto es útil para mejorar la legibilidad de las URLs y hacerlas más amigables para los usuarios y motores de búsqueda, ya que los slugs suelen ser más descriptivos y fáciles de recordar que los IDs numéricos. 
    public function getRouteKeyName(): string{
        
        // Se utiliza para indicar que la clave de ruta para el modelo Curso es el campo 'slug' en lugar del campo 'id'. Esto permite que las rutas que utilizan el modelo Curso puedan utilizar el valor del campo 'slug' en lugar del valor del campo 'id' para identificar un curso específico. Por ejemplo, en lugar de acceder a un curso mediante su ID (por ejemplo, /cursos/1), se puede acceder a él mediante su slug (por ejemplo, /cursos/curso-de-laravel). Esto es útil para mejorar la legibilidad de las URLs y hacerlas más amigables para los usuarios y motores de búsquedaYa que los slugs suelen ser más descriptivos y fáciles de recordar que los IDs numéricos.
        return 'slug'; 
    }
}
