<?php
namespace App\Http\Requests;
use App\Enums\FreteStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateFreteRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'origem' => ['sometimes','required','string','max:255'],
            'destino' => ['sometimes','required','string','max:255'],
            'remetente_id' => ['sometimes','required','exists:clientes,id'],
            'destinatario_id' => ['sometimes','required','exists:clientes,id'],
            'status' => ['sometimes','required', Rule::in(array_column(FreteStatus::cases(),'value'))]
        ];
    }
}
