<?php
require_once __DIR__ . '/../core/Model.php';

class Medico extends Model {

    public function listar(): array {
        $sql = "SELECT m.*, e.nome AS especialidade_nome
                FROM medicos m
                INNER JOIN especialidades e ON e.id = m.especialidade_id
                ORDER BY m.nome";
        return $this->db->query($sql)->fetchAll();
    }

    public function buscar(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT m.*, e.nome AS especialidade_nome
             FROM medicos m
             INNER JOIN especialidades e ON e.id = m.especialidade_id
             WHERE m.id = :id"
        );
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch();
        return $r ?: null;
    }

    public function porEspecialidade(int $especialidadeId): array {
        $stmt = $this->db->prepare(
            "SELECT m.*, e.nome AS especialidade_nome
             FROM medicos m
             INNER JOIN especialidades e ON e.id = m.especialidade_id
             WHERE m.especialidade_id = :id
             ORDER BY m.nome"
        );
        $stmt->execute([':id' => $especialidadeId]);
        return $stmt->fetchAll();
    }

    public function criar(string $nome, string $crm, int $especialidadeId, string $bio = ''): int {
        $stmt = $this->db->prepare(
            "INSERT INTO medicos (nome, crm, especialidade_id, bio)
             VALUES (:nome, :crm, :esp, :bio)"
        );
        $ok = $stmt->execute([
            ':nome' => $nome,
            ':crm'  => $crm,
            ':esp'  => $especialidadeId,
            ':bio'  => $bio,
        ]);
        return $ok ? (int)$this->db->lastInsertId() : 0;
    }

    public function atualizar(int $id, string $nome, string $crm, int $especialidadeId, string $bio = ''): bool {
        $stmt = $this->db->prepare(
            "UPDATE medicos SET nome = :nome, crm = :crm, especialidade_id = :esp, bio = :bio
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id'   => $id,
            ':nome' => $nome,
            ':crm'  => $crm,
            ':esp'  => $especialidadeId,
            ':bio'  => $bio,
        ]);
    }

    public function excluir(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM medicos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
