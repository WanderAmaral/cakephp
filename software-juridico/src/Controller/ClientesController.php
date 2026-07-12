<?php
declare(strict_types=1);

namespace App\Controller;

class ClientesController extends AppController
{
    /** Lista e pesquisa clientes. */
    public function index()
    {
        $busca = trim((string)$this->request->getQuery('busca'));
        $query = $this->Clientes->find()->order(['Clientes.nome' => 'ASC']);

        if ($busca !== '') {
            $query->where(['OR' => [
                'Clientes.nome LIKE' => "%{$busca}%",
                'Clientes.cpf LIKE' => "%{$busca}%",
                'Clientes.email LIKE' => "%{$busca}%",
            ]]);
        }

        $clientes = $this->paginate($query, ['limit' => 10]);
        $this->set(compact('clientes', 'busca'));
    }

    /** Exibe um cliente e seus processos. */
    public function view($id = null)
    {
        $cliente = $this->Clientes->get($id, ['contain' => ['Processos']]);
        $this->set(compact('cliente'));
    }

    /** Cadastra um cliente. */
    public function add()
    {
        $cliente = $this->Clientes->newEmptyEntity();
        if ($this->request->is('post')) {
            $cliente = $this->Clientes->patchEntity($cliente, $this->request->getData());
            if ($this->Clientes->save($cliente)) {
                $this->Flash->success('Cliente cadastrado com sucesso.');

                return $this->redirect(['action' => 'view', $cliente->id]);
            }
            $this->Flash->error('Revise os campos destacados.');
        }
        $this->set(compact('cliente'));
    }

    /** Edita um cliente. */
    public function edit($id = null)
    {
        $cliente = $this->Clientes->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $cliente = $this->Clientes->patchEntity($cliente, $this->request->getData());
            if ($this->Clientes->save($cliente)) {
                $this->Flash->success('Cliente atualizado com sucesso.');

                return $this->redirect(['action' => 'view', $cliente->id]);
            }
            $this->Flash->error('Revise os campos destacados.');
        }
        $this->set(compact('cliente'));
    }

    /** Exclui um cliente. */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $cliente = $this->Clientes->get($id);
        if ($this->Clientes->delete($cliente)) {
            $this->Flash->success('Cliente excluído.');
        } else {
            $this->Flash->error('Não foi possível excluir.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
