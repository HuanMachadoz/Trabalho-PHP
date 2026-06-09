<?php
require_once __DIR__ . '/../core/Model.php';

class Especialidade extends Model {

    public function listar(): array {
        $stmt = $this->db->query("SELECT * FROM especialidades ORDER BY nome");
        return $stmt->fetchAll();
    }

    public function buscar(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM especialidades WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch();
        return $r ?: null;
    }

    public function criar(string $nome, string $descricao): int {
        $stmt = $this->db->prepare(
            "INSERT INTO especialidades (nome, descricao) VALUES (:n, :d)"
        );
        $ok = $stmt->execute([':n' => $nome, ':d' => $descricao]);
        return $ok ? (int)$this->db->lastInsertId() : 0;
    }

    public function atualizar(int $id, string $nome, string $descricao): bool {
        $stmt = $this->db->prepare(
            "UPDATE especialidades SET nome = :n, descricao = :d WHERE id = :id"
        );
        return $stmt->execute([':id' => $id, ':n' => $nome, ':d' => $descricao]);
    }

    public function excluir(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM especialidades WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
