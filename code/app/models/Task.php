<?php
require_once __DIR__ . '/../../config/database.php';

class Task {
    private $db;

    public function __construct() {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("
            SELECT t.*, a.nome as aluno_nome 
            FROM tarefas t 
            LEFT JOIN alunos a ON t.aluno_id = a.id 
            ORDER BY t.data_atualizacao DESC
        ");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT t.*, a.nome as aluno_nome 
            FROM tarefas t 
            LEFT JOIN alunos a ON t.aluno_id = a.id 
            WHERE t.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($titulo, $descricao, $status, $prioridade, $aluno_id = null) {
        $stmt = $this->db->prepare("INSERT INTO tarefas (titulo, descricao, status, prioridade, aluno_id) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$titulo, $descricao, $status, $prioridade, $aluno_id]);
    }

    public function update($id, $titulo, $descricao, $status, $prioridade, $aluno_id = null) {
        $stmt = $this->db->prepare("UPDATE tarefas SET titulo = ?, descricao = ?, status = ?, prioridade = ?, aluno_id = ? WHERE id = ?");
        return $stmt->execute([$titulo, $descricao, $status, $prioridade, $aluno_id, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tarefas WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function countByStatus($status) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM tarefas WHERE status = ?");
        $stmt->execute([$status]);
        $result = $stmt->fetch();
        return $result['total'];
    }
}
?>

