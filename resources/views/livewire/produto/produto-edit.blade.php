
<div class="container mt-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">✏️ Editar Produto</h4>
            </div>

            <div class="card-body">
                <!-- wire:submit.prevent chama a função update() no seu arquivo ProdutoEdit.php -->
                <form wire:submit.prevent="update">
                    
                    <!-- Nome -->
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nome do Produto</label>
                        <input type="text" wire:model="nome" class="form-control @error('nome') is-invalid @enderror">
                        @error('nome') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="row">
                        <!-- Preço -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Preço (R$)</label>
                            <input type="number" step="0.01" wire:model="preco" class="form-control @error('preco') is-invalid @enderror">
                            @error('preco') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <!-- Estoque -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantidade em Estoque</label>
                            <input type="number" wire:model="estoque" class="form-control @error('estoque') is-invalid @enderror">
                            @error('estoque') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Botões -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="/produtos" class="btn btn-outline-secondary">Voltar para Lista</a>
                        <button type="submit" class="btn btn-primary px-4">Atualizar Produto</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
