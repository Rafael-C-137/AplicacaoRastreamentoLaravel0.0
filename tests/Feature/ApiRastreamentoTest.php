<?php
namespace Tests\Feature;
use App\Enums\FreteStatus;
use App\Models\Cliente;
use App\Models\Frete;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ApiRastreamentoTest extends TestCase
{
    use RefreshDatabase;
    public function test_cria_e_lista_cliente(): void
    {
        $this->postJson('/api/clientes',['nome'=>'Ana','telefone'=>'15999990003'])
            ->assertCreated()->assertJsonPath('data.nome','Ana');
        $this->getJson('/api/clientes')->assertOk()->assertJsonCount(1,'data.data');
    }
    public function test_valida_cliente_sem_nome_e_telefone_duplicado(): void
    {
        Cliente::factory()->create(['telefone'=>'15999990004']);
        $this->postJson('/api/clientes',['telefone'=>'15999990004'])->assertUnprocessable();
    }
    public function test_cria_frete_com_codigo_e_status_inicial(): void
    {
        $a=Cliente::factory()->create(); $b=Cliente::factory()->create();
        $r=$this->postJson('/api/fretes',['origem'=>'Sorocaba','destino'=>'Campinas',
            'remetente_id'=>$a->id,'destinatario_id'=>$b->id])->assertCreated();
        $this->assertNotEmpty($r->json('data.codigo_rastreio'));
        $this->assertSame(FreteStatus::EM_TRANSITO->value,$r->json('data.status'));
    }
    public function test_etapa_atualiza_status_e_bloqueia_apos_entrega(): void
    {
        $frete=Frete::factory()->create();
        $this->postJson('/api/etapas',['frete_id'=>$frete->id,'descricao'=>'Saiu para entrega',
            'tipo_etapa'=>'SAIU_PARA_ENTREGA'])->assertCreated();
        $this->assertSame(FreteStatus::SAIU_PARA_ENTREGA,$frete->fresh()->status);
        $this->postJson('/api/etapas',['frete_id'=>$frete->id,'descricao'=>'Entregue',
            'tipo_etapa'=>'ENTREGUE'])->assertCreated();
        $this->postJson('/api/etapas',['frete_id'=>$frete->id,'descricao'=>'Nova etapa',
            'tipo_etapa'=>'EM_TRANSITO'])->assertUnprocessable();
    }
    public function test_rastreamento_por_codigo_e_404(): void
    {
        $frete=Frete::factory()->create(['codigo_rastreio'=>'ABCD1234']);
        $this->getJson('/api/rastreamento/abcd1234')->assertOk()
            ->assertJsonPath('data.codigo_rastreio','ABCD1234');
        $this->getJson('/api/rastreamento/NAOEXISTE')->assertNotFound();
    }
    public function test_crud_completo_cliente(): void
    {
        $cliente=Cliente::factory()->create();
        $this->getJson("/api/clientes/{$cliente->id}")->assertOk();
        $this->patchJson("/api/clientes/{$cliente->id}",['nome'=>'Nome Novo'])
            ->assertOk()->assertJsonPath('data.nome','Nome Novo');
        $this->deleteJson("/api/clientes/{$cliente->id}")->assertOk();
        $this->assertDatabaseMissing('clientes',['id'=>$cliente->id]);
    }
    public function test_home_e_painel_admin_respondem(): void
    {
        $this->get('/')->assertOk();
        $this->get('/admin/login')->assertOk();
    }

    public function test_crud_completo_frete_e_etapa(): void
    {
        $frete = \App\Models\Frete::factory()->create();
        $this->getJson("/api/fretes/{$frete->id}")->assertOk()->assertJsonPath('data.id', $frete->id);
        $this->patchJson("/api/fretes/{$frete->id}", ['destino' => 'São Paulo'])
            ->assertOk()->assertJsonPath('data.destino', 'São Paulo');
        $etapa = \App\Models\Etapa::factory()->create(['frete_id' => $frete->id]);
        $this->getJson("/api/etapas/{$etapa->id}")->assertOk();
        $this->patchJson("/api/etapas/{$etapa->id}", ['descricao' => 'Chegou ao centro de distribuição'])
            ->assertOk()->assertJsonPath('data.descricao', 'Chegou ao centro de distribuição');
        $this->deleteJson("/api/etapas/{$etapa->id}")->assertOk();
        $this->deleteJson("/api/fretes/{$frete->id}")->assertOk();
        $this->assertDatabaseMissing('fretes', ['id' => $frete->id]);
    }
    public function test_validacao_frete_e_etapa(): void
    {
        $this->postJson('/api/fretes', ['origem' => 'Sorocaba'])->assertUnprocessable()
            ->assertJsonValidationErrors(['destino', 'remetente_id', 'destinatario_id']);
        $this->postJson('/api/etapas', ['frete_id' => 9999, 'descricao' => 'X', 'tipo_etapa' => 'INVALIDO'])
            ->assertUnprocessable()->assertJsonValidationErrors(['frete_id', 'tipo_etapa']);
    }
    public function test_404_em_recursos_inexistentes(): void
    {
        $this->getJson('/api/clientes/9999')->assertNotFound();
        $this->getJson('/api/fretes/9999')->assertNotFound();
        $this->getJson('/api/etapas/9999')->assertNotFound();
    }
    public function test_listagens_paginadas_e_ola(): void
    {
        \App\Models\Frete::factory()->count(3)->create();
        $this->getJson('/api/fretes')->assertOk()->assertJsonCount(3, 'data.data')
            ->assertJsonPath('data.total', 3);
        $this->getJson('/api/ola')->assertOk()->assertJsonPath('message', 'Ola mundo');
    }
    public function test_telas_publicas_rastreamento_e_historico(): void
    {
        $cliente = Cliente::factory()->create(['telefone' => '15999990009']);
        $frete = \App\Models\Frete::factory()->create(['codigo_rastreio' => 'WXYZ9876', 'remetente_id' => $cliente->id]);
        $this->get('/rastreamento?codigo_rastreio=WXYZ9876')->assertOk()->assertSee('WXYZ9876');
        $this->get('/historico?telefone=15999990009')->assertOk();
        $this->get('/rastreamento?codigo_rastreio=NAOEXISTE')->assertRedirect();
    }
}
