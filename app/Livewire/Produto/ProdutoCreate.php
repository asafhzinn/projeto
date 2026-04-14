<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public $nome, $preco, $estoque;

    public function save()
    {
        $this->validate([
            'nome' => 'required',
            'preco' => 'required|numeric',
            'estoque' => 'required|integer',
        ]);

        Produto::create([
            'nome' => $this->nome,
            'preco' => $this->preco,
            'estoque' => $this->estoque,
        ]);

        return redirect()->route('produtos.index');
    }

    public function render()
    {
        return view('livewire.produto.produto-create'); // Removido o ->layout()
    }
}
