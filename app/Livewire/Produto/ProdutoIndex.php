<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoIndex extends Component
{
     public $search = '';

    // Função que deleta o produto do banco de dados
    public function excluir($id)
    {
        $produto = Produto::find($id);
        if ($produto) {
            $produto->delete();
            session()->flash('message', 'Produto removido do estoque!');
        }
    }

    public function render()
    {
        $produtos = Produto::where('nome', 'like', '%' . $this->search . '%')->get();

        return view('livewire.produto.produto-index', [
            'produtos' => $produtos
        ]);
    }
}

