<?php

namespace Tests\Feature;

use App\Models\Empresa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LicencaTest extends TestCase
{
    use RefreshDatabase;

    public function test_cria_lista_atualiza_e_isola_por_empresa(): void
    {
        $empresaA = Empresa::create(['nome' => 'Empresa A']);
        $empresaB = Empresa::create(['nome' => 'Empresa B']);
        $usuarioA = User::factory()->create();
        $usuarioB = User::factory()->create();
        $usuarioA->forceFill(['empresa_id' => $empresaA->id])->save();
        $usuarioB->forceFill(['empresa_id' => $empresaB->id])->save();
        $dados = ['numero' => 'LP-01', 'orgao' => 'IBAMA', 'validade' => '2027-12-31'];

        $this->getJson('/api/licencas')->assertUnauthorized();
        $resposta = $this->actingAs($usuarioA)->postJson('/api/licencas', $dados)
            ->assertCreated()->assertJsonPath('empresa_id', $empresaA->id);
        $id = $resposta->json('id');
        $this->actingAs($usuarioB)->getJson('/api/licencas')->assertOk()->assertExactJson([]);
        $this->actingAs($usuarioB)->putJson("/api/licencas/{$id}", $dados)->assertNotFound();
        $this->actingAs($usuarioA)->putJson("/api/licencas/{$id}", [...$dados, 'orgao' => 'Órgão estadual'])
            ->assertOk()->assertJsonPath('orgao', 'Órgão estadual');
        $this->actingAs($usuarioA)->getJson('/api/licencas')->assertJsonCount(1);
        $this->actingAs($usuarioA)->postJson('/api/licencas', $dados)->assertUnprocessable();
        $this->actingAs($usuarioA)->postJson('/api/licencas', [...$dados, 'empresa_id' => $empresaB->id])->assertUnprocessable();
        $this->actingAs($usuarioA)->postJson('/api/licencas', [...$dados, 'numero' => 'LP-02', 'validade' => '2027-02-30'])->assertUnprocessable();
        $this->actingAs($usuarioB)->postJson('/api/licencas', $dados)->assertCreated();
    }
}
