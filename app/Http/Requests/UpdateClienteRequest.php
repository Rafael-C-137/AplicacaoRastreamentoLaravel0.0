<?php
namespace App\Http\Requests;
use App\Enums\FreteStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'nome' => ['sometimes','required','string','max:255'],
            'telefone' => ['sometimes','required','string','regex:/^\d+$/', Rule::unique('clientes','telefone')->ignore($this->route('cliente'))]
        ];
    }
}
