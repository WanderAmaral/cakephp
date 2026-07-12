<?php
declare(strict_types=1);

namespace App\Controller;

class ProcessosController extends AppController
{
    /** Lista e filtra processos. */
    public function index()
    {
        $status = (string)$this->request->getQuery('status');
        $query = $this->Processos->find()
            ->contain(['Clientes'])
            ->order(['Processos.created' => 'DESC']);

        if (in_array($status, ['novo', 'em_andamento', 'concluido'], true)) {
            $query->where(['Processos.status' => $status]);
        }

        $processos = $this->paginate($query, ['limit' => 10]);
        $this->set(compact('processos', 'status'));
    }

    /** Exibe um processo. */
    public function view($id = null)
    {
        $processo = $this->Processos->get($id, ['contain' => ['Clientes']]);
        $this->set(compact('processo'));
    }

    /** Cadastra um processo. */
    public function add()
    {
        $processo = $this->Processos->newEmptyEntity();
        if ($this->request->is('post')) {
            $processo = $this->Processos->patchEntity($processo, $this->request->getData());
            if ($this->Processos->save($processo)) {
                $this->Flash->success('Processo cadastrado com sucesso.');

                return $this->redirect(['action' => 'view', $processo->id]);
            }
            $this->Flash->error('Revise os campos destacados.');
        }
        $clientes = $this->Processos->Clientes->find('list')->order(['nome' => 'ASC'])->all();
        $this->set(compact('processo', 'clientes'));
    }

    /** Edita um processo. */
    public function edit($id = null)
    {
        $processo = $this->Processos->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $processo = $this->Processos->patchEntity($processo, $this->request->getData());
            if ($this->Processos->save($processo)) {
                $this->Flash->success('Processo atualizado com sucesso.');

                return $this->redirect(['action' => 'view', $processo->id]);
            }
            $this->Flash->error('Revise os campos destacados.');
        }
        $clientes = $this->Processos->Clientes->find('list')->order(['nome' => 'ASC'])->all();
        $this->set(compact('processo', 'clientes'));
    }

    /** Exclui um processo. */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $processo = $this->Processos->get($id);
        if ($this->Processos->delete($processo)) {
            $this->Flash->success('Processo excluído.');
        } else {
            $this->Flash->error('Não foi possível excluir o processo.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
