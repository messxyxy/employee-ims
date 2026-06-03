<?php
require_once __DIR__ . '/BaseModel.php';

class RoleModel extends BaseModel {

    public function getAll(): array {
        return $this->db->query(
            "SELECT r.*, COUNT(e.employee_id) as employee_count
             FROM roles r LEFT JOIN employees e ON r.role_id = e.role_id
             GROUP BY r.role_id ORDER BY r.role_name"
        )->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE role_id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name): bool {
        $stmt = $this->db->prepare("INSERT INTO roles (role_name) VALUES (:name)");
        return $stmt->execute([':name' => $name]);
    }

    public function update(int $id, string $name): bool {
        $stmt = $this->db->prepare("UPDATE roles SET role_name = :name WHERE role_id = :id");
        return $stmt->execute([':name' => $name, ':id' => $id]);
    }

    public function delete(int $id): array {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM employees WHERE role_id = :id");
        $stmt->execute([':id' => $id]);
        if ((int)$stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Cannot delete role with assigned employees.'];
        }
        $stmt = $this->db->prepare("DELETE FROM roles WHERE role_id = :id");
        $stmt->execute([':id' => $id]);
        return ['success' => true, 'message' => 'Role deleted.'];
    }

    public function nameExists(string $name, int $excludeId = 0): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM roles WHERE role_name = :name AND role_id != :id");
        $stmt->execute([':name' => $name, ':id' => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
