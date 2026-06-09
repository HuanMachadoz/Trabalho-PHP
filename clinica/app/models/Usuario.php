<?php
require_once __DIR__ . '/../core/Model.php';

class Usuario extends Model {

    public function listar(): array {
        $stmt = $this->db->query("SELECT id, nome, email, tipo, criado_em FROM usuarios ORDER BY nome");
        return $stmt->fetchAll();
    }

    public function buscar(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch();
        return $r ?: null;
    }

    public function buscarPorEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $r = $stmt->fetch();
        return $r ?: null;
    }

    public function criar(string $nome, string $email, string $senha, string $tipo = 'paciente'): int {

        $hash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (:nome, :email, :senha, :tipo)";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            ':nome'  => $nome,
            ':email' => $email,
            ':senha' => $hash,
            ':tipo'  => $tipo,
        ]);
        return $ok ? (int)$this->db->lastInsertId() : 0;
    }

    public function atualizar(int $id, string $nome, string $email, string $tipo): bool {
        $sql = "UPDATE usuarios SET nome = :nome, email = :email, tipo = :tipo WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'    => $id,
            ':nome'  => $nome,
            ':email' => $email,
            ':tipo'  => $tipo,
        ]);
    }

    public function excluir(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
