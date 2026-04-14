<?php

namespace App\Livewire\Cliente;

use App\Models\Cliente;
use Livewire\Component;

class ClienteEdit extends Component
{
     public $clienteId, $nome, $identificador, $cargo, $data_nascimento, $email, $telefone;

    public function mount($id)
    {
        $cliente = Cliente::findOrFail($id);
        $this->clienteId = $cliente->id;
        $this->nome = $cliente->nome;
        $this->identificador = $cliente->identificador;
        $this->cargo = $cliente->cargo;
        $this->data_nascimento = $cliente->data_nascimento;
        $this->email = $cliente->email;
        $this->telefone = $cliente->telefone;
    }

    public function update()
    {
        $cliente = Cliente::find($this->clienteId);
        $cliente->update([
            'nome' => $this->nome,
            'identificador' => $this->identificador,
            'cargo' => $this->cargo,
            'data_nascimento' => $this->data_nascimento,
            'email' => $this->email,
            'telefone' => $this->telefone,
        ]);

        return redirect()->route('clientes.index');
    }

    public function render()
    {
        return view('livewire.cliente.cliente-edit');
    }
}
