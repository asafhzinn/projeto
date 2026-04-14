<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produtomovimentacao extends Model
{
    use HasFactory;
      protected $fillable = ['produto_id', 'tipo', 'quantidade', 'motivo'];

    // Relacionamento para saber de qual produto é a movimentação
    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}
