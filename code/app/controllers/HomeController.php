<?php
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Student.php';

class HomeController {
    private $taskModel;
    private $studentModel;

    public function __construct() {
        $this->taskModel = new Task();
        $this->studentModel = new Student();
    }

    public function index() {
        $tarefas = $this->taskModel->getAll();
        $totalPendentes = $this->taskModel->countByStatus('pendente');
        $totalEmAndamento = $this->taskModel->countByStatus('em_andamento');
        $totalConcluidas = $this->taskModel->countByStatus('concluida');
        $alunos = $this->studentModel->getAll();
        $totalAlunos = $this->studentModel->count();

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/tasks/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}
?>

