<?php
namespace Database\Factories;
use App\Models\Frete;
use Illuminate\Database\Eloquent\Factories\Factory;
class EtapaFactory extends Factory
{
    public function definition(): array
    { return ['frete_id'=>Frete::factory(),'descricao'=>fake()->sentence(4)]; }
}
