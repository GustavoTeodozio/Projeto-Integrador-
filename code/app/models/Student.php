<?php
require_once __DIR__ . '/../../config/database.php';

class Student {
    private $db;

    public function __construct() {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM alunos ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM alunos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($nome, $email, $telefone) {
        $stmt = $this->db->prepare("INSERT INTO alunos (nome, email, telefone) VALUES (?, ?, ?)");
        return $stmt->execute([$nome, $email, $telefone]);
    }

    public function update($id, $nome, $email, $telefone) {
        $stmt = $this->db->prepare("UPDATE alunos SET nome = ?, email = ?, telefone = ? WHERE id = ?");
        return $stmt->execute([$nome, $email, $telefone, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM alunos WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM alunos");
        $result = $stmt->fetch();
        return $result['total'];
    }
}
?>

