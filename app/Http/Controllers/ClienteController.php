<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
class ClienteController extends Controller
{
    public function index(): JsonResponse { return response()->json(['data' => Cliente::latest()->paginate(15)]); }
    public function store(StoreClienteRequest $request): JsonResponse
    { return response()->json(['message'=>'Cliente criado com sucesso.','data'=>Cliente::create($request->validated())], 201); }
    public function show(Cliente $cliente): JsonResponse
    { return response()->json(['data'=>$cliente->load('enviados','recebidos')]); }
    public function update(UpdateClienteRequest $request, Cliente $cliente): JsonResponse
    { $cliente->update($request->validated()); return response()->json(['message'=>'Cliente atualizado com sucesso.','data'=>$cliente]); }
    public function destroy(Cliente $cliente): JsonResponse
    { $cliente->delete(); return response()->json(['message'=>'Cliente removido com sucesso.']); }
}
