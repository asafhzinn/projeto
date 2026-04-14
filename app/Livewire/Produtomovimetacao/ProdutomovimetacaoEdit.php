<?php

namespace App\Livewire\Produtomovimetacao;

use App\Models\Produto;
use App\Models\Produtomovimentacao;
use Livewire\Component;

class ProdutomovimetacaoEdit extends Component
{
   public $movId, $motivo, $tipo, $quantidade, $produtoNome, $estoqueAtual;

    public function mount($id)
    {
        // Carrega a movimentação junto com os dados do produto relacionado
        $mov = Produtomovimentacao::with('produto')->findOrFail($id);

        $this->movId = $mov->id;
        $this->motivo = $mov->motivo;
        $this->tipo = $mov->tipo;
        $this->quantidade = $mov->quantidade;
        
        // Interligação: Pega os dados do produto cadastrado
        $this->produtoNome = $mov->produto->nome; // Ajuste conforme o campo na sua tabela de produtos
        $this->estoqueAtual = $mov->produto->quantidade; 
    }

    public function update()
    {
        $this->validate([
            'motivo' => 'required|min:3',
        ]);

        $mov = Produtomovimentacao::find($this->movId);
        $mov->update([
            'motivo' => $this->motivo
        ]);

        return redirect()->route('movimentacao.index');
    }

    public function render()
    {
        return view('livewire.produto.produtomovimentacao-edit');
    }
}
