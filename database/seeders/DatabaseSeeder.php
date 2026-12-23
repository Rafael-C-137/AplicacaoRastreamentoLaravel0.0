<?php
namespace Database\Seeders;
use App\Enums\FreteStatus;
use App\Models\Cliente;
use App\Models\Etapa;
use App\Models\Frete;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email'=>'admin@rastreamento.test'],[
            'name'=>'Admin','password'=>Hash::make('password')]);
        $remetente = Cliente::updateOrCreate(['telefone'=>'15999990001'],['nome'=>'Cliente Remetente (demo)']);
        $destinatario = Cliente::updateOrCreate(['telefone'=>'15999990002'],['nome'=>'Cliente Destinatário (demo)']);
        $frete = Frete::updateOrCreate(['codigo_rastreio'=>'DEMO1234'],[
            'origem'=>'Sorocaba - SP','destino'=>'São Paulo - SP',
            'status'=>FreteStatus::EM_TRANSITO,
            'remetente_id'=>$remetente->id,'destinatario_id'=>$destinatario->id]);
        Etapa::firstOrCreate(['frete_id'=>$frete->id,'descricao'=>'Objeto postado em Sorocaba - SP']);
        Etapa::firstOrCreate(['frete_id'=>$frete->id,'descricao'=>'Em trânsito para São Paulo - SP']);
    }
}
