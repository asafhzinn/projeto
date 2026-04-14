<?php

use App\Livewire\Cliente\ClienteCreate;
use App\Livewire\Cliente\ClienteEdit;
use App\Livewire\Cliente\ClienteIndex;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\Produtomovimetacao\ProdutomovimetacaoCreate;
use App\Livewire\Produtomovimetacao\ProdutomovimetacaoEdit;
use App\Livewire\Produtomovimetacao\ProdutomovimetacaoIndex;
use Illuminate\Support\Facades\Route;

Route::get('/produtos', ProdutoIndex::class)->name('produtos.index');
Route::get('/produtos/create', ProdutoCreate::class)->name('produtos.create');
Route::get('/produtos/{id}/edit', ProdutoEdit::class)->name('produtos.edit');

Route::get('/clientes', ClienteIndex::class)->name('clientes.index');
Route::get('/clientes/create', ClienteCreate::class)->name('clientes.create');
Route::get('/clientes/{id}/edit', ClienteEdit::class)->name('clientes.edit');

// Rota inicial (opcional - redireciona para a lista de produtos)
Route::get('/', function () {
    return redirect()->route('produtos.index');
});

// Rotas de Clientes
Route::get('/clientes', App\Livewire\Cliente\ClienteIndex::class)->name('clientes.index');
Route::get('/clientes/create', App\Livewire\Cliente\ClienteCreate::class)->name('clientes.create');

// Rotas de Produtos
Route::get('/produtos', App\Livewire\Produto\ProdutoIndex::class)->name('produtos.index');
Route::get('/produtos/create', App\Livewire\Produto\ProdutoCreate::class)->name('produtos.create');

Route::get('/movimentacao', ProdutomovimetacaoIndex::class)->name('movimentacao.index');

// Tela para registrar uma nova entrada ou saída
Route::get('/movimentacao/create', ProdutomovimetacaoCreate::class)
    ->name('movimentacao.create');

// Tela para editar um registro de movimentação existente
Route::get('/movimentacao/{id}/edit', ProdutomovimetacaoEdit::class)
    ->name('movimentacao.edit');