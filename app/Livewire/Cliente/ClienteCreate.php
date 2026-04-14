<?php

namespace App\Livewire\Cliente;

use App\Models\Cliente;
use Livewire\Component;

class ClienteCreate extends Component
{
    public $nome, $identificador, $cpf, $telefone, $cargo, $data_nascimento;

    public function save()
    {
        // 2. Adicione uma validação para garantir que não fiquem vazios
        $this->validate([
            'nome' => 'required',
            'cpf' => 'required',
            'telefone' => 'required',
        ]);

        Cliente::create([
            'nome' => $this->nome,
            'identificador' => $this->identificador,
            'cpf' => $this->cpf,
            'telefone' => $this->telefone,
            'cargo' => $this->cargo,
            'data_nascimento' => $this->data_nascimento,
        ]);

        return redirect()->route('clientes.index');
    }
}
