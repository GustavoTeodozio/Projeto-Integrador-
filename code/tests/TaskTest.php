<?php
require_once __DIR__ . '/../app/models/Task.php';

class TaskTest {
    private $taskModel;

    public function __construct() {
        $this->taskModel = new Task();
    }

    public function testCreate() {
        $result = $this->taskModel->create(
            'Teste de Tarefa',
            'Descrição de teste',
            'pendente',
            'media'
        );
        return $result ? 'PASS' : 'FAIL';
    }

    public function testGetAll() {
        $tarefas = $this->taskModel->getAll();
        return is_array($tarefas) ? 'PASS' : 'FAIL';
    }

    public function testGetById() {
        $tarefas = $this->taskModel->getAll();
        if (!empty($tarefas)) {
            $id = $tarefas[0]['id'];
            $tarefa = $this->taskModel->getById($id);
            return $tarefa && $tarefa['id'] == $id ? 'PASS' : 'FAIL';
        }
        return 'SKIP';
    }

    public function testUpdate() {
        $tarefas = $this->taskModel->getAll();
        if (!empty($tarefas)) {
            $id = $tarefas[0]['id'];
            $result = $this->taskModel->update(
                $id,
                'Tarefa Atualizada',
                'Nova descrição',
                'em_andamento',
                'alta'
            );
            return $result ? 'PASS' : 'FAIL';
        }
        return 'SKIP';
    }

    public function testCountByStatus() {
        $count = $this->taskModel->countByStatus('pendente');
        return is_numeric($count) ? 'PASS' : 'FAIL';
    }

    public function runAll() {
        echo "Executando testes...\n\n";
        
        $tests = [
            'testCreate' => 'Criar tarefa',
            'testGetAll' => 'Listar todas as tarefas',
            'testGetById' => 'Buscar tarefa por ID',
            'testUpdate' => 'Atualizar tarefa',
            'testCountByStatus' => 'Contar tarefas por status'
        ];

        $results = [];
        foreach ($tests as $method => $description) {
            $result = $this->$method();
            $results[$description] = $result;
            echo "$description: $result\n";
        }

        echo "\nResumo:\n";
        $passed = count(array_filter($results, fn($r) => $r === 'PASS'));
        $total = count($results);
        echo "Passou: $passed/$total\n";
    }
}

if (php_sapi_name() === 'cli') {
    $test = new TaskTest();
    $test->runAll();
}
?>

