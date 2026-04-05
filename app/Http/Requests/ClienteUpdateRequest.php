<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clienteId = $this->route('cliente'); // Pega o ID da URL

        return [
            'nome_completo' => 'sometimes|string|max:200',
            'cpf' => ['sometimes', 'string', 'size:14', Rule::unique('clientes')->ignore($clienteId)],
            'email' => ['sometimes', 'email', 'max:150', Rule::unique('clientes')->ignore($clienteId)],
            'telefone' => 'sometimes|string|max:20',
            'data_nascimento' => 'sometimes|date|before:today',
            'logradouro' => 'nullable|string|max:150',
            'numero' => 'nullable|string|max:10',
            'complemento' => 'nullable|string|max:100',
            'bairro' => 'nullable|string|max:100',
            'cidade' => 'nullable|string|max:100',
            'estado' => 'nullable|string|size:2',
            'cep' => 'nullable|string|max:9',
            'status' => 'sometimes|in:ativo,inativo',
        ];
    }

    public function messages(): array
    {
        return [
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
        ];
    }
}