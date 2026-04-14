<?php

namespace App\Livewire\Produtomovimetacao;

use App\Models\Produtomovimentacao;
use Livewire\Component;

class ProdutomovimetacaoIndex extends Component
{
public function render()
{
   return view('livewire.produtomovimetacao.produtomovimetacao-index', [
        'movimentacoes' => \App\Models\Produtomovimentacao::with('produto')->latest()->get()
    ]);
}
}
