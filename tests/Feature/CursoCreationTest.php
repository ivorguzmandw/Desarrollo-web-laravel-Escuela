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
            ->post(route('cursos.store'), [
                'nombre' => '',
                'descripcion' => '',
                'categoria' => '',
            ]);

        $response->assertRedirect(route('cursos.create'))
            ->assertSessionHasErrors(['nombre', 'descripcion', 'categoria']);
        $this->assertDatabaseCount('cursos', 0);
    }

    public function test_course_is_created_with_valid_fields(): void
    {
        $response = $this->post(route('cursos.store'), [
            'nombre' => 'Laravel',
            'descripcion' => 'Curso de Laravel',
            'categoria' => 'Desarrollo web',
        ]);

        $curso = Curso::firstOrFail();

        $response->assertRedirect(route('cursos.show', $curso->id));
        $this->assertDatabaseHas('cursos', [
            'nombre' => 'Laravel',
            'descripcion' => 'Curso de Laravel',
            'categoria' => 'Desarrollo web',
        ]);
    }

    public function test_course_can_be_updated_with_valid_fields(): void
    {
        $curso = Curso::create([
            'nombre' => 'Laravel inicial',
            'descripcion' => 'Curso inicial',
            'categoria' => 'Desarrollo',
        ]);

        $response = $this->put(route('cursos.update', $curso->id), [
            'nombre' => 'Laravel avanzado',
            'descripcion' => 'Curso avanzado',
            'categoria' => 'Programación',
        ]);

        $response->assertRedirect(route('cursos.show', $curso->id));
        $this->assertDatabaseHas('cursos', [
            'id' => $curso->id,
            'nombre' => 'Laravel avanzado',
            'descripcion' => 'Curso avanzado',
            'categoria' => 'Programación',
        ]);
    }
}
