
<div>
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success">ProdutoFacíl</h2>
            <p class="text-muted">Cadastro de Funcionário</p>
        </div>
        <div class="card shadow p-4 border-0">
            <form wire:submit.prevent="save">
                <div class="row g-3">
                    <!-- Nome -->
                    <div class="col-md-12">
                        <label class="form-label">Nome Completo</label>
                        <input type="text" wire:model="nome" class="form-control shadow-sm" placeholder="Digite o nome completo" required>
                    </div>

                    <!-- CPF -->
                    <div class="col-md-6">
                        <label class="form-label">CPF</label>
                        <input type="text" wire:model="cpf" class="form-control shadow-sm" placeholder="000.000.000-00" required>
                    </div>

                    <!-- Telefone -->
                    <div class="col-md-6">
                        <label class="form-label">Telefone/WhatsApp</label>
                        <input type="tel" wire:model="telefone" class="form-control shadow-sm" placeholder="(00) 00000-0000" required>
                    </div>

                    <!-- ID Funcionário -->
                    <div class="col-md-4">
                        <label class="form-label">ID Funcionário</label>
                        <input type="text" wire:model="identificador" class="form-control shadow-sm" placeholder="Ex: 123" required>
                    </div>

                    <!-- Cargo -->
                    <div class="col-md-4">
                        <label class="form-label">Cargo</label>
                        <select wire:model="cargo" class="form-select shadow-sm" required>
                            <option value="">Selecione...</option>
                            <option value="Caixa">Caixa</option>
                            <option value="Repositor">Repositor</option>
                        </select>
                    </div>

                    <!-- Data de Nascimento -->
                    <div class="col-md-4">
                        <label class="form-label">Data de Nascimento</label>
                        <input type="date" wire:model="data_nascimento" class="form-control shadow-sm" required>
                    </div>

                    <!-- Botões -->
                    <div class="col-12 mt-4 text-end">
                        <a href="/clientes" class="btn btn-secondary me-2">Voltar</a>
                        <button type="submit" class="btn btn-success px-4 shadow">Salvar Funcionário</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>