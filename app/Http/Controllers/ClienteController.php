<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Http\Requests\ClienteStoreRequest;
use App\Http\Requests\ClienteUpdateRequest;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Listar clientes com paginação e filtros.
     */
    public function index(Request $request)
    {
        $query = Cliente::query();

        // Filtros
        if ($request->filled('nome')) {
            $query->where('nome_completo', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('cpf')) {
            $query->where('cpf', $request->cpf);
        }
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('cidade')) {
            $query->where('cidade', 'like', '%' . $request->cidade . '%');
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Paginação (15 por página, pode ser customizado via ?per_page=)
        $perPage = $request->input('per_page', 15);
        $clientes = $query->paginate($perPage);

        return response()->json($clientes, 200);
    }

    /**
     * Criar um novo cliente.
     */
    public function store(ClienteStoreRequest $request)
    {
        $cliente = Cliente::create($request->validated());

        return response()->json([
            'mensagem' => 'Cliente criado com sucesso',
            'cliente' => $cliente
        ], 201);
    }

    /**
     * Buscar um cliente específico.
     */
    public function show($id)
    {
        $cliente = Cliente::find($id);
        if (!$cliente) {
            return response()->json(['mensagem' => 'Cliente não encontrado'], 404);
        }
        return response()->json($cliente, 200);
    }

    /**
     * Atualizar um cliente.
     */
    public function update(ClienteUpdateRequest $request, $id)
    {
        $cliente = Cliente::find($id);
        if (!$cliente) {
            return response()->json(['mensagem' => 'Cliente não encontrado'], 404);
        }

        $cliente->update($request->validated());
        return response()->json($cliente, 200);
    }

    /**
     * Soft delete (marcar como deletado).
     */
    public function destroy($id)
    {
        $cliente = Cliente::find($id);
        if (!$cliente) {
            return response()->json(['mensagem' => 'Cliente não encontrado'], 404);
        }

        $cliente->delete();
        return response()->json(['mensagem' => 'Cliente desativado com sucesso'], 200);
    }

    /**
     * Restaurar cliente soft deleted.
     */
    public function restore($id)
    {
        $cliente = Cliente::withTrashed()->find($id);
        if (!$cliente) {
            return response()->json(['mensagem' => 'Cliente não encontrado'], 404);
        }

        $cliente->restore();
        return response()->json(['mensagem' => 'Cliente restaurado com sucesso'], 200);
    }

    /**
     * Deletar fisicamente (force delete).
     */
    public function forceDelete($id)
    {
        $cliente = Cliente::withTrashed()->find($id);
        if (!$cliente) {
            return response()->json(['mensagem' => 'Cliente não encontrado'], 404);
        }

        $cliente->forceDelete();
        return response()->json(['mensagem' => 'Cliente removido permanentemente'], 200);
    }
}
