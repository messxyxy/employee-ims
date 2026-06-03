<?php
require_once __DIR__ . '/BaseModel.php';

class SiteModel extends BaseModel {

    public function getAll(): array {
        return $this->db->query(
            "SELECT s.*, COUNT(e.employee_id) as employee_count
             FROM sites s LEFT JOIN employees e ON s.site_id = e.site_id
             GROUP BY s.site_id ORDER BY s.site_name"
        )->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM sites WHERE site_id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name): bool {
        $stmt = $this->db->prepare("INSERT INTO sites (site_name) VALUES (:name)");
        return $stmt->execute([':name' => $name]);
    }

    public function update(int $id, string $name): bool {
        $stmt = $this->db->prepare("UPDATE sites SET site_name = :name WHERE site_id = :id");
        return $stmt->execute([':name' => $name, ':id' => $id]);
    }

    public function delete(int $id): array {
        // Check if site has employees
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM employees WHERE site_id = :id");
        $stmt->execute([':id' => $id]);
        if ((int)$stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Cannot delete site with assigned employees.'];
        }
        $stmt = $this->db->prepare("DELETE FROM sites WHERE site_id = :id");
        $stmt->execute([':id' => $id]);
        return ['success' => true, 'message' => 'Site deleted.'];
    }

    public function nameExists(string $name, int $excludeId = 0): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM sites WHERE site_name = :name AND site_id != :id");
        $stmt->execute([':name' => $name, ':id' => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
