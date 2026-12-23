<?php
namespace App\Http\Controllers;
use App\Enums\FreteStatus;
use App\Http\Requests\StoreEtapaRequest;
use App\Http\Requests\UpdateEtapaRequest;
use App\Models\Etapa;
use App\Models\Frete;
use Illuminate\Http\JsonResponse;
class EtapaController extends Controller
{
    public function index(): JsonResponse { return response()->json(['data'=>Etapa::with('frete')->latest()->paginate(15)]); }
    public function store(StoreEtapaRequest $request): JsonResponse
    {
        $dados = $request->validated();
        $frete = Frete::findOrFail($dados['frete_id']);
        if ($frete->status === FreteStatus::ENTREGUE) {
            return response()->json(['message'=>'Não é possível adicionar etapas a um frete que já foi entregue.'], 422);
        }
        $etapa = Etapa::create(['frete_id'=>$dados['frete_id'],'descricao'=>$dados['descricao']]);
        $frete->update(['status'=>FreteStatus::fromName($dados['tipo_etapa'])]);
        return response()->json(['message'=>'Etapa criada com sucesso.','data'=>$etapa], 201);
    }
    public function show(Etapa $etapa): JsonResponse { return response()->json(['data'=>$etapa->load('frete')]); }
    public function update(UpdateEtapaRequest $request, Etapa $etapa): JsonResponse
    { $etapa->update($request->validated()); return response()->json(['message'=>'Etapa atualizada com sucesso.','data'=>$etapa]); }
    public function destroy(Etapa $etapa): JsonResponse
    { $etapa->delete(); return response()->json(['message'=>'Etapa removida com sucesso.']); }
}
