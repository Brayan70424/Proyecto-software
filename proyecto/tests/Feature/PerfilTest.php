<?php

namespace Tests\Feature;

use App\Models\Tarea;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\PreparaTablasUsuario;
use Tests\TestCase;

class PerfilTest extends TestCase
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

    public function test_un_visitante_no_puede_ver_ni_editar_el_perfil(): void
    {
        $this->get('/perfil')->assertRedirect('/login');
        $this->put('/perfil', ['nombre' => 'X', 'correo' => 'x@test.local'])->assertRedirect('/login');
    }

    public function test_muestra_los_datos_y_el_total_de_tareas_completadas(): void
    {
        $usuario = $this->usuario();
        $otro = $this->usuario('otro@test.local');
        $datos = ['descripcion' => null, 'fecha_inicio' => '2026-12-01', 'fecha_fin' => '2026-12-02'];
        Tarea::create([...$datos, 'usuario_id' => $usuario->id_usuario, 'nombre' => 'A', 'estado' => 'Completada']);
        Tarea::create([...$datos, 'usuario_id' => $usuario->id_usuario, 'nombre' => 'B', 'estado' => 'Pendiente']);
        Tarea::create([...$datos, 'usuario_id' => $otro->id_usuario, 'nombre' => 'C', 'estado' => 'Completada']);

        $this->actingAs($usuario)->get('/perfil')
            ->assertOk()
            ->assertSee('ana@test.local')
            ->assertSee('1</strong>', false)
            ->assertSee('tarea completada en total');
    }

    public function test_actualiza_nombre_y_correo(): void
    {
        $usuario = $this->usuario();

        $this->actingAs($usuario)
            ->put('/perfil', ['nombre' => 'Ana Nueva', 'correo' => 'ANA.Nueva@Test.Local'])
            ->assertRedirect('/perfil')
            ->assertSessionHas('exito');

        $usuario->refresh();
        $this->assertSame('Ana Nueva', $usuario->nombre);
        $this->assertSame('ana.nueva@test.local', $usuario->correo);
    }

    public function test_puede_guardar_su_propio_correo_sin_cambiarlo(): void
    {
        $usuario = $this->usuario();

        $this->actingAs($usuario)
            ->put('/perfil', ['nombre' => 'Ana', 'correo' => 'ANA@test.local'])
            ->assertSessionHasNoErrors();
    }

    public function test_rechaza_un_correo_de_otro_usuario_sin_importar_mayusculas(): void
    {
        $usuario = $this->usuario();
        $this->usuario('otro@test.local');

        $this->actingAs($usuario)
            ->put('/perfil', ['nombre' => 'Ana', 'correo' => 'OTRO@test.local'])
            ->assertSessionHasErrors(['correo' => 'Este correo electrónico ya está registrado.']);

        $this->assertSame('ana@test.local', $usuario->fresh()->correo);
    }

    public function test_valida_campos_obligatorios_y_formato_de_correo(): void
    {
        $usuario = $this->usuario();

        $this->actingAs($usuario)->put('/perfil', ['nombre' => '', 'correo' => ''])
            ->assertSessionHasErrors(['nombre' => 'El nombre es obligatorio.', 'correo' => 'El correo electrónico es obligatorio.']);

        $this->actingAs($usuario)->put('/perfil', ['nombre' => 'Ana', 'correo' => 'no-es-correo'])
            ->assertSessionHasErrors(['correo' => 'El correo electrónico no tiene un formato válido.']);
    }
}
