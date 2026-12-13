<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Contracts\View\View;

final class ClienteController extends Controller
{
    // Lista os clientes com seus perfis financeiros e pedidos.
    public function index(): View
    {
        $clientes = Cliente::with('perfilFinanceiro')
            ->withCount('pedidos')
            ->orderBy('razao_social')
            ->get();

        return view('clientes.index', [
            'clientes' => $clientes,
            'titulo' => 'Clientes Industriais'
        ]);
    }
}