<?php

namespace Tests\Feature;

use App\Models\Curso;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CursoCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_fields_are_required(): void
    {
        $response = $this->from(route('cursos.create'))
            ->post(route('cursos.dataFormCursos'), [
                'in_nombre' => '',
                'in_descripcion' => '',
                'in_categoria' => '',
            ]);

        $response->assertRedirect(route('cursos.create'))
            ->assertSessionHasErrors(['in_nombre', 'in_descripcion', 'in_categoria']);
        $this->assertDatabaseCount('cursos', 0);
    }

    public function test_course_is_created_with_valid_fields(): void
    {
        $response = $this->post(route('cursos.dataFormCursos'), [
            'in_nombre' => 'Laravel',
            'in_descripcion' => 'Curso de Laravel',
            'in_categoria' => 'Desarrollo web',
        ]);

        $curso = Curso::firstOrFail();

        $response->assertRedirect(route('cursos.show', $curso->id));
        $this->assertDatabaseHas('cursos', [
            'nombre' => 'Laravel',
            'descripcion' => 'Curso de Laravel',
            'categoria' => 'Desarrollo web',
        ]);
    }
}
