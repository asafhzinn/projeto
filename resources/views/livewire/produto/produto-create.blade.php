
<div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white"><h4>Novo Produto</h4></div>
            <div class="card-body">
                <form wire:submit.prevent="save">
                    <div class="mb-3">
                        <label>Nome</label>
                        <input type="text" wire:model="nome" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Preço</label>
                        <input type="number" step="0.01" wire:model="preco" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Estoque</label>
                        <input type="number" wire:model="estoque" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="/produtos" class="btn btn-secondary">Voltar</a>
                </form>
            </div>
        </div>
    </div>