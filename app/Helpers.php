<?php

    namespace App;

    use App\Models\Frete;
    use Illuminate\Support\Str;

    class Helpers
    {
        static public function geraCodigoRastrioUnico(): string 
        {
            do {
                $codigo = Str::upper(Str::random(8));
                
                $existeFreteComEsseCodigo = Frete::where('codigo_rastrio', $codigo)->exists();
            } while($existeFreteComEsseCodigo);

            return $codigo;
        }
    }
?>