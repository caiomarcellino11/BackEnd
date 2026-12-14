<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEntregaRequest;
use App\Http\Requests\UpdateEntregaRequest;
use App\Http\Resources\EntregaResource;
use App\Models\Entrega;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

final class EntregaController extends Controller
{
    // Lista as entregas com paginação.
    public function index(): AnonymousResourceCollection
    {
        $entregas = Entrega::with('pedido.cliente')
            ->orderByDesc('created_at')
            ->paginate(10);

        return EntregaResource::collection($entregas);
    }

    // Cadastra uma nova entrega.
    public function store(StoreEntregaRequest $request): JsonResponse
    {
        $entrega = Entrega::create($request->validated());
        $entrega->refresh()->load('pedido.cliente');

        return EntregaResource::make($entrega)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    // Exibe uma entrega específica.
    public function show(Entrega $entrega): EntregaResource
    {
        $entrega->load('pedido.cliente');

        return EntregaResource::make($entrega);
    }

    // Atualiza os dados de uma entrega.
    public function update(
        UpdateEntregaRequest $request,
        Entrega $entrega
    ): EntregaResource {
        $entrega->update($request->validated());
        $entrega->load('pedido.cliente');

        return EntregaResource::make($entrega);
    }

    // Remove uma entrega.
    public function destroy(Entrega $entrega): Response
    {
        $entrega->delete();

        return response()->noContent();
    }
}