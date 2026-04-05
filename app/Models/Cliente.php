<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use HasFactory, SoftDeletes;

    // Nome da tabela
    protected $table = 'clientes';

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'nome_completo',
        'cpf',
        'email',
        'telefone',
        'data_nascimento',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'status',
    ];

    // Conversões automáticas de tipos
    protected $casts = [
        'data_nascimento' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}