<?php
require_once __DIR__ . '/../models/Student.php';

class StudentController {
    private $studentModel;

    public function __construct() {
        $this->studentModel = new Student();
    }

    public function index() {
        $alunos = $this->studentModel->getAll();
        $totalAlunos = $this->studentModel->count();

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/students/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->studentModel->create(
                $_POST['nome'] ?? '',
                $_POST['email'] ?? '',
                $_POST['telefone'] ?? ''
            );
            header('Location: ' . BASE_URL . 'alunos');
            exit;
        }

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/students/create.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function edit($id) {
        $aluno = $this->studentModel->getById($id);

        if (!$aluno) {
            header('Location: ' . BASE_URL . 'alunos');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->studentModel->update(
                $id,
                $_POST['nome'] ?? '',
                $_POST['email'] ?? '',
                $_POST['telefone'] ?? ''
            );
            header('Location: ' . BASE_URL . 'alunos');
            exit;
        }

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/students/edit.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->studentModel->delete($id);
        }
        header('Location: ' . BASE_URL . 'alunos');
        exit;
    }
}
?>


