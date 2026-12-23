<?php
namespace App\Http\Controllers;
use App\Enums\FreteStatus;
use App\Helpers;
use App\Http\Requests\StoreFreteRequest;
use App\Http\Requests\UpdateFreteRequest;
use App\Models\Frete;
use Illuminate\Http\JsonResponse;
class FreteController extends Controller
{
    public function index(): JsonResponse
    { return response()->json(['data'=>Frete::with('remetente','destinatario','etapas')->latest()->paginate(15)]); }
    public function store(StoreFreteRequest $request): JsonResponse
    {
        $dados = $request->validated();
        $dados['codigo_rastreio'] = Helpers::geraCodigoRastreioUnico();
        $dados['status'] = FreteStatus::EM_TRANSITO;
        return response()->json(['message'=>'Frete criado com sucesso.','data'=>Frete::create($dados)], 201);
    }
    public function show(Frete $frete): JsonResponse
    { return response()->json(['data'=>$frete->load('remetente','destinatario','etapas')]); }
    public function update(UpdateFreteRequest $request, Frete $frete): JsonResponse
    { $frete->update($request->validated()); return response()->json(['message'=>'Frete atualizado com sucesso.','data'=>$frete]); }
    public function destroy(Frete $frete): JsonResponse
    { $frete->delete(); return response()->json(['message'=>'Frete removido com sucesso.']); }
    public function rastreamento(string $codigo): JsonResponse
    {
        $frete = Frete::where('codigo_rastreio', strtoupper($codigo))->with('etapas','remetente','destinatario')->first();
        if (! $frete) return response()->json(['message'=>'Frete não encontrado.'], 404);
        return response()->json(['data'=>$frete]);
    }
}
