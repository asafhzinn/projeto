<?php

namespace App\Livewire\Produtomovimetacao;

use App\Models\Produto;
use App\Models\Produtomovimentacao;
use Livewire\Component;

class ProdutomovimetacaoCreate extends Component
{
     public $produto_id, $tipo = 'entrada', $quantidade, $motivo;

    public function save()
    {
        $this->validate([
            'produto_id' => 'required|exists:produtos,id',
            'quantidade' => 'required|integer|min:1',
            'tipo' => 'required|in:entrada,saida',
            'motivo' => 'nullable|string|max:255',
        ]);

        $produto = Produto::find($this->produto_id);

        // Verifica estoque se for saída
        if ($this->tipo == 'saida' && $produto->estoque < $this->quantidade) {
            session()->flash('error', 'Estoque insuficiente para esta saída!');
            return;
        }

        // 1. Atualiza o estoque na tabela de Produtos
        if ($this->tipo == 'entrada') {
            $produto->increment('estoque', $this->quantidade);
        } else {
            $produto->decrement('estoque', $this->quantidade);
        }

        // 2. Registra a movimentação no histórico
        Produtomovimentacao::create([
            'produto_id' => $this->produto_id,
            'tipo' => $this->tipo,
            'quantidade' => $this->quantidade,
            'motivo' => $this->motivo,
        ]);

        return redirect()->route('movimentacao.index');
    }

    public function render()
    {
        // Certifique-se que o caminho abaixo reflete a pasta exata em resources/views/livewire
        return view('livewire.produtomovimetacao.produtomovimetacao-create', [
            'produtos' => Produto::all()
        ]);
    }
}
