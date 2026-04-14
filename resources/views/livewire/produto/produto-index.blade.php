
<div class="container">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold">Estoque de Produtos</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="/produtos/create" class="btn btn-success"> + Novo Produto</a>
        </div>
    </div>

    <!-- Alerta de Sucesso (Opcional) -->
    @if(session()->has('message'))
        <div class="alert alert-success shadow-sm mb-4">{{ session('message') }}</div>
    @endif

    <!-- Barra de Pesquisa -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">🔍</span>
                <input type="text" 
                       wire:model.live="search" 
                       class="form-control border-start-0 shadow-none" 
                       placeholder="Pesquisar produto pelo nome...">
            </div>
        </div>
    </div>

    <!-- Tabela de Produtos -->
    <table class="table table-hover bg-white rounded shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Nome</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produtos as $produto)
            <tr>
                <td>{{ $produto->nome }}</td>
                <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                <td>{{ $produto->estoque }} un</td>
                <td class="text-center">
                    <div class="d-flex justify-content-center gap-2">
                        <!-- Botão Editar -->
                        <a href="/produtos/{{ $produto->id }}/edit" class="btn btn-sm btn-primary">
                            Editar
                        </a>

                        <!-- Botão Excluir -->
                        <button 
                            wire:click="excluir({{ $produto->id }})" 
                            wire:confirm="Deseja realmente apagar este produto do banco de dados?"
                            class="btn btn-sm btn-danger"
                        >
                            Excluir
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>