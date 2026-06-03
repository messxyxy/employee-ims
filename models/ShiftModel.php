<?php
require_once __DIR__ . '/BaseModel.php';

class ShiftModel extends BaseModel {

    public function getAll(): array {
        return $this->db->query(
            "SELECT sh.*, COUNT(e.employee_id) as employee_count
             FROM shifts sh LEFT JOIN employees e ON sh.shift_id = e.shift_id
             GROUP BY sh.shift_id ORDER BY sh.shift_name"
        )->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM shifts WHERE shift_id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name): bool {
        $stmt = $this->db->prepare("INSERT INTO shifts (shift_name) VALUES (:name)");
        return $stmt->execute([':name' => $name]);
    }

    public function update(int $id, string $name): bool {
        $stmt = $this->db->prepare("UPDATE shifts SET shift_name = :name WHERE shift_id = :id");
        return $stmt->execute([':name' => $name, ':id' => $id]);
    }

    public function delete(int $id): array {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM employees WHERE shift_id = :id");
        $stmt->execute([':id' => $id]);
        if ((int)$stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Cannot delete shift with assigned employees.'];
        }
        $stmt = $this->db->prepare("DELETE FROM shifts WHERE shift_id = :id");
        $stmt->execute([':id' => $id]);
        return ['success' => true, 'message' => 'Shift deleted.'];
    }

    public function nameExists(string $name, int $excludeId = 0): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM shifts WHERE shift_name = :name AND shift_id != :id");
        $stmt->execute([':name' => $name, ':id' => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
