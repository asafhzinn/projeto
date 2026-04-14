<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;
  protected $fillable = ['nome', 'identificador', 'cpf', 'telefone', 'cargo', 'data_nascimento', 'email'];
}
