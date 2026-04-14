<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $produtoId, $nome, $preco, $estoque;

    public function mount($id)
    {
        $produto = Produto::findOrFail($id);
        $this->produtoId = $produto->id;
        $this->nome = $produto->nome;
        $this->preco = $produto->preco;
        $this->estoque = $produto->estoque;
    }

    public function update()
    {
        $this->validate([
            'nome' => 'required',
            'preco' => 'required|numeric',
            'estoque' => 'required|integer',
        ]);

        $produto = Produto::find($this->produtoId);
        $produto->update([
            'nome' => $this->nome,
            'preco' => $this->preco,
            'estoque' => $this->estoque,
        ]);

        return redirect()->route('produtos.index');
    }

    public function render()
    {
        return view('livewire.produto.produto-edit'); // Removido o ->layout()
    }
}
