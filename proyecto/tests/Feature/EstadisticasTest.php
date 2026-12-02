<?php

namespace Tests\Feature;

use App\Models\Tarea;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\PreparaTablasUsuario;
use Tests\TestCase;

class EstadisticasTest extends TestCase
{
    use RefreshDatabase;
    use PreparaTablasUsuario;

    protected function setUp(): void
    {
        parent::setUp();
        $this->crearTablasDeUsuario();
    }

    private function usuario(string $correo = 'ana@test.local'): Usuario
    {
        return Usuario::create(['nombre' => 'Ana Prueba', 'correo' => $correo, 'password' => 'Abcd1234']);
    }

    private function tarea(Usuario $usuario, string $estado): void
    {
        Tarea::create([
            'usuario_id' => $usuario->id_usuario,
            'nombre' => 'Tarea',
            'descripcion' => null,
            'fecha_inicio' => '2026-12-01',
            'fecha_fin' => '2026-12-02',
            'estado' => $estado,
        ]);
    }

    public function test_un_visitante_no_puede_ver_las_estadisticas(): void
    {
        $this->get('/estadisticas')->assertRedirect('/login');
    }

    public function test_cuenta_las_tareas_por_estado_y_calcula_la_tasa(): void
    {
        $usuario = $this->usuario();
        foreach (['Pendiente', 'Pendiente', 'En progreso', 'Completada'] as $estado) {
            $this->tarea($usuario, $estado);
        }

        $respuesta = $this->actingAs($usuario)->get('/estadisticas')->assertOk()->assertSee('25%');

        $this->assertSame(['Pendiente' => 2, 'En progreso' => 1, 'Completada' => 1], $respuesta->viewData('conteos'));
        $this->assertSame(4, $respuesta->viewData('total'));
        $this->assertSame(25, $respuesta->viewData('tasa'));
    }

    public function test_solo_cuenta_las_tareas_del_usuario_autenticado(): void
    {
        $usuario = $this->usuario();
        $otro = $this->usuario('otro@test.local');
        $this->tarea($usuario, 'Completada');
        $this->tarea($otro, 'Pendiente');
        $this->tarea($otro, 'Completada');

        $respuesta = $this->actingAs($usuario)->get('/estadisticas');

        $this->assertSame(['Pendiente' => 0, 'En progreso' => 0, 'Completada' => 1], $respuesta->viewData('conteos'));
        $this->assertSame(100, $respuesta->viewData('tasa'));
    }

    public function test_sin_tareas_muestra_ceros_y_un_mensaje(): void
    {
        $respuesta = $this->actingAs($this->usuario())->get('/estadisticas')
            ->assertOk()
            ->assertSee('Aún no tienes tareas');

        $this->assertSame(0, $respuesta->viewData('total'));
        $this->assertSame(0, $respuesta->viewData('tasa'));
    }
}
