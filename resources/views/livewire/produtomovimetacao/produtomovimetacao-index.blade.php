<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📊 Histórico de Movimentações</h2>
        {{-- Botão para criar nova movimentação --}}
        <a href="/movimentacao/create" wire:navigate class="btn btn-primary">Nova Movimentação</a>
    </div>

    <div class="card shadow-sm border-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Data</th>
                    <th>Produto</th>
                    <th>Tipo</th>
                    <th>Qtd</th>
                    <th>Motivo</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movimentacoes as $mov)
                <tr>
                    <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $mov->produto->nome ?? 'Produto não encontrado' }}</td>
                    <td>
                        <span class="badge {{ $mov->tipo == 'entrada' ? 'bg-success' : 'bg-danger' }}">
                            {{ strtoupper($mov->tipo) }}
                        </span>
                    </td>
                    <td>{{ $mov->quantidade }}</td>
                    <td>{{ $mov->motivo }}</td>
                    <td class="text-center">
                        {{-- Botão de Editar --}}
                        <a href="{{ route('movimentacao.edit', $mov->id) }}" 
                           wire:navigate 
                           class="btn btn-sm btn-warning shadow-sm">
                            ✏️ Editar
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Nenhuma movimentação encontrada.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>