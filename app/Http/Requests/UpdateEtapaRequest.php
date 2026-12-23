<?php
namespace App\Http\Requests;
use App\Enums\FreteStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateEtapaRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'frete_id' => ['sometimes','required','exists:fretes,id'],
            'descricao' => ['sometimes','required','string','max:255']
        ];
    }
}
