<?php
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Student.php';

class TaskController {
    private $taskModel;
    private $studentModel;

    public function __construct() {
        $this->taskModel = new Task();
        $this->studentModel = new Student();
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->taskModel->create(
                $_POST['titulo'] ?? '',
                $_POST['descricao'] ?? '',
                $_POST['status'] ?? 'pendente',
                $_POST['prioridade'] ?? 'media',
                !empty($_POST['aluno_id']) ? $_POST['aluno_id'] : null
            );
            header('Location: ' . BASE_URL);
            exit;
        }

        $alunos = $this->studentModel->getAll();
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/tasks/create.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function edit($id) {
        $tarefa = $this->taskModel->getById($id);
        
        if (!$tarefa) {
            header('Location: ' . BASE_URL);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->taskModel->update(
                $id,
                $_POST['titulo'] ?? '',
                $_POST['descricao'] ?? '',
                $_POST['status'] ?? 'pendente',
                $_POST['prioridade'] ?? 'media',
                !empty($_POST['aluno_id']) ? $_POST['aluno_id'] : null
            );
            header('Location: ' . BASE_URL);
            exit;
        }

        $alunos = $this->studentModel->getAll();
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/tasks/edit.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->taskModel->delete($id);
        }
        header('Location: ' . BASE_URL);
        exit;
    }
}
?>

