<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Agente;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AgenteTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function puede_crear_agente_con_datos_validos()
    {
        $response = $this->post('/agentes', [
            'nombre' => 'Phoenix',
            'rol' => 'Duelista',
            'habilidad' => 'Controla fuego para atacar y curarse.',
        ]);

        $response->assertRedirect('/agentes');
        $this->assertDatabaseHas('agentes', [
            'nombre' => 'Phoenix',
        ]);
    }

    /** @test */
    public function no_puede_crear_agente_con_nombre_duplicado()
    {
        Agente::create([
            'nombre' => 'Sage',
            'rol' => 'Centinela',
            'habilidad' => 'Curación y muro de hielo.',
        ]);

        $response = $this->post('/agentes', [
            'nombre' => 'Sage',
            'rol' => 'Centinela',
            'habilidad' => 'Otra descripción.',
        ]);

        $response->assertSessionHasErrors('nombre');
    }

    /** @test */
    public function el_campo_rol_es_obligatorio()
    {
        $response = $this->post('/agentes', [
            'nombre' => 'Jett',
            'rol' => '', // vacío
            'habilidad' => 'Movilidad rápida y cuchillos.',
        ]);

        $response->assertSessionHasErrors('rol');
    }

    /** @test */
    public function el_formulario_de_creacion_funciona()
    {
        $response = $this->get('/agentes/create');
        $response->assertStatus(200);
        $response->assertSee('Crear Agente');
    }
}
