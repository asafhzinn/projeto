<div class="container mt-4">
    <div class="card shadow p-4 border-0">
        <h4 class="fw-bold text-primary mb-4">🔄 Registrar Movimentação</h4>
        
        {{-- Alerta de erro (ex: estoque insuficiente) --}}
        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="save">
            <div class="row g-3">
                {{-- Seleção de Produto --}}
                <div class="col-md-6">
                    <label class="form-label">Produto</label>
                    <select wire:model="produto_id" class="form-select @error('produto_id') is-invalid @enderror">
                        <option value="">Selecione o produto...</option>
                        @foreach($produtos as $produto)
                            <option value="{{ $produto->id }}">
                                {{ $produto->nome }} (Estoque: {{ $produto->estoque }})
                            </option>
                        @endforeach
                    </select>
                    @error('produto_id') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                {{-- Operação --}}
                <div class="col-md-3">
                    <label class="form-label">Operação</label>
                    <select wire:model="tipo" class="form-select @error('tipo') is-invalid @enderror">
                        <option value="entrada">⬆️ Entrada</option>
                        <option value="saida">⬇️ Saída</option>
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
                    <label class="form-label">Motivo</label>
                    <input type="text" wire:model="motivo" class="form-control @error('motivo') is-invalid @enderror" placeholder="Ex: Reposição de estoque">
                    @error('motivo') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                {{-- Botões --}}
                <div class="col-12 text-end mt-4">
                    <a href="{{ route('movimentacao.index') }}" wire:navigate class="btn btn-secondary me-2">Voltar</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <span wire:loading class="spinner-border spinner-border-sm me-1"></span>
                        Confirmar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>