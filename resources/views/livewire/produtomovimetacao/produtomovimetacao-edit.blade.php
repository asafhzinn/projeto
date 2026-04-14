<div class="container mt-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">✏️ Editar Registro de Movimentação #{{ $movimentacaoId }}</h4>
        </div>
        <div class="card-body">
            <form wire:submit.prevent="update">
                <div class="row g-3">
                    {{-- Produto (Bloqueado para edição para manter integridade) --}}
                    <div class="col-md-6">
                        <label class="form-label">Produto (Somente Leitura)</label>
                        <select wire:model="produto_id" class="form-select bg-light @error('produto_id') is-invalid @enderror" disabled>
                            <option value="">Selecione o produto</option>
                            @foreach($produtos as $produto)
                                <option value="{{ $produto->id }}">{{ $produto->nome }}</option>
                            @endforeach
                        </select>
                        @error('produto_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Operação --}}
                    <div class="col-md-3">
                        <label class="form-label">Operação</label>
                        <select wire:model="tipo" class="form-select @error('tipo') is-invalid @enderror">
                            <option value="entrada">Entrada</option>
                            <option value="saida">Saída</option>
                        </select>
                        @error('tipo') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Quantidade --}}
                    <div class="col-md-3">
                        <label class="form-label">Quantidade</label>
                        <input type="number" wire:model="quantidade" class="form-control @error('quantidade') is-invalid @enderror">
                        @error('quantidade') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Motivo --}}
                    <div class="col-12">
                        <label class="form-label">Motivo/Correção</label>
                        <input type="text" wire:model="motivo" class="form-control @error('motivo') is-invalid @enderror" placeholder="Ex: Erro de digitação no lançamento anterior">
                        @error('motivo') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Botões --}}
                    <div class="col-12 text-end mt-4">
                        <a href="{{ route('movimentacao.index') }}" wire:navigate class="btn btn-secondary me-2">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning px-4">
                            <span wire:loading class="spinner-border spinner-border-sm me-1"></span>
                            Salvar Alterações
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Alerta Informativo --}}
    <div class="alert alert-info mt-3 small shadow-sm">
        <i class="bi bi-info-circle-fill me-1"></i>
        <strong>Atenção:</strong> Alterar a quantidade ou tipo aqui modifica apenas o **histórico**. Para que o estoque atual do produto seja recalculado corretamente, você deve implementar a lógica de estorno no componente ou realizar um novo lançamento.
    </div>
</div>