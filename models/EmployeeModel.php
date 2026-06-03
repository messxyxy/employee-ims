<?php
require_once __DIR__ . '/BaseModel.php';

class EmployeeModel extends BaseModel {

    public function getAll(array $filters = []): array {
        $sql = "SELECT e.*, s.site_name, r.role_name, sh.shift_name
                FROM employees e
                JOIN sites s  ON e.site_id  = s.site_id
                JOIN roles r  ON e.role_id  = r.role_id
                JOIN shifts sh ON e.shift_id = sh.shift_id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND e.status = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['site_id'])) {
            $sql .= " AND e.site_id = :site_id";
            $params[':site_id'] = $filters['site_id'];
        }
        if (!empty($filters['role_id'])) {
            $sql .= " AND e.role_id = :role_id";
            $params[':role_id'] = $filters['role_id'];
        }
        if (!empty($filters['shift_id'])) {
            $sql .= " AND e.shift_id = :shift_id";
            $params[':shift_id'] = $filters['shift_id'];
        }

        $sql .= " ORDER BY e.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT e.*, s.site_name, r.role_name, sh.shift_name
             FROM employees e
             JOIN sites s   ON e.site_id  = s.site_id
             JOIN roles r   ON e.role_id  = r.role_id
             JOIN shifts sh ON e.shift_id = sh.shift_id
             WHERE e.employee_id = :id"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO employees (first_name, middle_name, last_name, site_id, role_id, shift_id, status, photo)
             VALUES (:first_name, :middle_name, :last_name, :site_id, :role_id, :shift_id, :status, :photo)"
        );
        return $stmt->execute([
            ':first_name'  => $data['first_name'],
            ':middle_name' => $data['middle_name'] ?: null,
            ':last_name'   => $data['last_name'],
            ':site_id'     => $data['site_id'],
            ':role_id'     => $data['role_id'],
            ':shift_id'    => $data['shift_id'],
            ':status'      => $data['status'],
            ':photo'       => $data['photo'] ?? null,
        ]);
    }

    public function update(int $id, array $data): bool {
        // Only update photo column if a new one was provided
        if (!empty($data['photo'])) {
            $stmt = $this->db->prepare(
                "UPDATE employees
                 SET first_name=:first_name, middle_name=:middle_name, last_name=:last_name,
                     site_id=:site_id, role_id=:role_id, shift_id=:shift_id, status=:status, photo=:photo
                 WHERE employee_id=:id"
            );
            return $stmt->execute([
                ':first_name'  => $data['first_name'],
                ':middle_name' => $data['middle_name'] ?: null,
                ':last_name'   => $data['last_name'],
                ':site_id'     => $data['site_id'],
                ':role_id'     => $data['role_id'],
                ':shift_id'    => $data['shift_id'],
                ':status'      => $data['status'],
                ':photo'       => $data['photo'],
                ':id'          => $id,
            ]);
        } else {
            $stmt = $this->db->prepare(
                "UPDATE employees
                 SET first_name=:first_name, middle_name=:middle_name, last_name=:last_name,
                     site_id=:site_id, role_id=:role_id, shift_id=:shift_id, status=:status
                 WHERE employee_id=:id"
            );
            return $stmt->execute([
                ':first_name'  => $data['first_name'],
                ':middle_name' => $data['middle_name'] ?: null,
                ':last_name'   => $data['last_name'],
                ':site_id'     => $data['site_id'],
                ':role_id'     => $data['role_id'],
                ':shift_id'    => $data['shift_id'],
                ':status'      => $data['status'],
                ':id'          => $id,
            ]);
        }
    }

    public function delete(int $id): bool {
        // Get photo filename before deleting so caller can remove the file
        $stmt = $this->db->prepare("SELECT photo FROM employees WHERE employee_id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row && $row['photo']) {
            $file = __DIR__ . '/../assets/uploads/' . $row['photo'];
            if (file_exists($file)) @unlink($file);
        }
        $stmt = $this->db->prepare("DELETE FROM employees WHERE employee_id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countAll(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM employees")->fetchColumn();
    }

    public function countByStatus(string $status): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM employees WHERE status = :status");
        $stmt->execute([':status' => $status]);
        return (int)$stmt->fetchColumn();
    }

    public function countBySite(): array {
        return $this->db->query(
            "SELECT s.site_name, COUNT(e.employee_id) as total
             FROM sites s LEFT JOIN employees e ON s.site_id = e.site_id
             GROUP BY s.site_id ORDER BY total DESC"
        )->fetchAll();
    }

    public function countByRole(): array {
        return $this->db->query(
            "SELECT r.role_name, COUNT(e.employee_id) as total
             FROM roles r LEFT JOIN employees e ON r.role_id = e.role_id
             GROUP BY r.role_id ORDER BY total DESC"
        )->fetchAll();
    }

    public function getRecent(int $limit = 5): array {
        $stmt = $this->db->prepare(
            "SELECT e.*, s.site_name, r.role_name, sh.shift_name
             FROM employees e
             JOIN sites s   ON e.site_id  = s.site_id
             JOIN roles r   ON e.role_id  = r.role_id
             JOIN shifts sh ON e.shift_id = sh.shift_id
             ORDER BY e.created_at DESC LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
