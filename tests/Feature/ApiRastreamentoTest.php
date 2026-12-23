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
}
