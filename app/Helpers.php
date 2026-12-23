<?php
namespace App;
use App\Models\Frete;
use Illuminate\Support\Str;
class Helpers
{
    public static function geraCodigoRastreioUnico(): string
    {
        do {
            $codigo = Str::upper(Str::random(8));
        } while (Frete::where('codigo_rastreio', $codigo)->exists());
        return $codigo;
    }
    /** @deprecated Use geraCodigoRastreioUnico() */
    public static function geraCodigoRastrioUnico(): string { return self::geraCodigoRastreioUnico(); }
}
