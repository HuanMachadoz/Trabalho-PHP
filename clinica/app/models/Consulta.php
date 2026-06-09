<?php
require_once __DIR__ . '/../core/Model.php';

class Consulta extends Model {

    public function listarTodas(): array {
        $sql = "SELECT c.*,
                       u.nome AS paciente_nome,
                       m.nome AS medico_nome,
                       e.nome AS especialidade_nome
                FROM consultas c
                INNER JOIN usuarios u  ON u.id = c.paciente_id
                INNER JOIN medicos  m  ON m.id = c.medico_id
                INNER JOIN especialidades e ON e.id = m.especialidade_id
                ORDER BY c.data_hora DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function listarDoPaciente(int $pacienteId): array {
        $sql = "SELECT c.*,
                       m.nome AS medico_nome,
                       e.nome AS especialidade_nome
                FROM consultas c
                INNER JOIN medicos m ON m.id = c.medico_id
                INNER JOIN especialidades e ON e.id = m.especialidade_id
                WHERE c.paciente_id = :pid
                ORDER BY c.data_hora DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':pid' => $pacienteId]);
        return $stmt->fetchAll();
    }

    public function buscar(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM consultas WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch();
        return $r ?: null;
    }

    public function criar(int $pacienteId, int $medicoId, string $dataHora, string $observacao = ''): int {
        $sql = "INSERT INTO consultas (paciente_id, medico_id, data_hora, observacao, status)
                VALUES (:p, :m, :dh, :obs, 'agendada')";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            ':p'   => $pacienteId,
            ':m'   => $medicoId,
            ':dh'  => $dataHora,
            ':obs' => $observacao,
        ]);
        return $ok ? (int)$this->db->lastInsertId() : 0;
    }

    public function atualizar(int $id, int $medicoId, string $dataHora, string $status, string $observacao = ''): bool {
        $sql = "UPDATE consultas
                SET medico_id = :m, data_hora = :dh, status = :st, observacao = :obs
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'  => $id,
            ':m'   => $medicoId,
            ':dh'  => $dataHora,
            ':st'  => $status,
            ':obs' => $observacao,
        ]);
    }

    public function excluir(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM consultas WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
