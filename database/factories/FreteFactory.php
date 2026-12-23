<?php
namespace Database\Factories;
use App\Enums\FreteStatus;
use App\Helpers;
use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;
class FreteFactory extends Factory
{
    public function definition(): array
    {
        return ['origem'=>fake()->city(),'destino'=>fake()->city(),
            'codigo_rastreio'=>Helpers::geraCodigoRastreioUnico(),
            'status'=>FreteStatus::EM_TRANSITO,
            'remetente_id'=>Cliente::factory(),'destinatario_id'=>Cliente::factory()];
    }
}
