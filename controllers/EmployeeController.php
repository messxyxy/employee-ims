<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/EmployeeModel.php';
require_once __DIR__ . '/../models/SiteModel.php';
require_once __DIR__ . '/../models/RoleModel.php';
require_once __DIR__ . '/../models/ShiftModel.php';

class EmployeeController extends BaseController {

    private EmployeeModel $model;
    private SiteModel $siteModel;
    private RoleModel $roleModel;
    private ShiftModel $shiftModel;

    public function __construct() {
        $this->model      = new EmployeeModel();
        $this->siteModel  = new SiteModel();
        $this->roleModel  = new RoleModel();
        $this->shiftModel = new ShiftModel();
    }

    public function index(): void {
        $filters   = [
            'status'   => $_GET['status']   ?? '',
            'site_id'  => $_GET['site_id']  ?? '',
            'role_id'  => $_GET['role_id']  ?? '',
            'shift_id' => $_GET['shift_id'] ?? '',
        ];
        $employees = $this->model->getAll($filters);
        $sites     = $this->siteModel->getAll();
        $roles     = $this->roleModel->getAll();
        $shifts    = $this->shiftModel->getAll();
        $this->render('employees/index', compact('employees', 'sites', 'roles', 'shifts', 'filters'));
    }

    public function create(): void {
        $sites  = $this->siteModel->getAll();
        $roles  = $this->roleModel->getAll();
        $shifts = $this->shiftModel->getAll();
        $this->render('employees/create', compact('sites', 'roles', 'shifts'));
    }

    public function store(): void {
        $data = $this->validatePost();
        if ($data === null) {
            $this->setFlash('error', 'All required fields must be filled.');
            $this->redirect($this->getBasePath() . '/employees/create');
            return;
        }
        $photo = $this->handlePhotoUpload();
        if ($photo) $data['photo'] = $photo;

        if ($this->model->create($data)) {
            $this->setFlash('success', 'Employee added successfully.');
        } else {
            $this->setFlash('error', 'Failed to add employee.');
        }
        $this->redirect($this->getBasePath() . '/employees/index');
    }

    public function view(int $id): void {
        $employee = $this->model->getById($id);
        if (!$employee) {
            $this->setFlash('error', 'Employee not found.');
            $this->redirect($this->getBasePath() . '/employees/index');
            return;
        }
        $this->render('employees/view', compact('employee'));
    }

    public function edit(int $id): void {
        $employee = $this->model->getById($id);
        if (!$employee) {
            $this->setFlash('error', 'Employee not found.');
            $this->redirect($this->getBasePath() . '/employees/index');
            return;
        }
        $sites  = $this->siteModel->getAll();
        $roles  = $this->roleModel->getAll();
        $shifts = $this->shiftModel->getAll();
        $this->render('employees/edit', compact('employee', 'sites', 'roles', 'shifts'));
    }

    public function update(int $id): void {
        $data = $this->validatePost();
        if ($data === null) {
            $this->setFlash('error', 'All required fields must be filled.');
            $this->redirect($this->getBasePath() . '/employees/edit/' . $id);
            return;
        }
        $photo = $this->handlePhotoUpload();
        if ($photo) {
            // Delete old photo file when replacing
            $existing = $this->model->getById($id);
            if ($existing && $existing['photo']) {
                $old = __DIR__ . '/../assets/uploads/' . $existing['photo'];
                if (file_exists($old)) @unlink($old);
            }
            $data['photo'] = $photo;
        }
        if ($this->model->update($id, $data)) {
            $this->setFlash('success', 'Employee updated successfully.');
        } else {
            $this->setFlash('error', 'Failed to update employee.');
        }
        $this->redirect($this->getBasePath() . '/employees/index');
    }

    public function delete(int $id): void {
        if ($this->model->delete($id)) {
            $this->setFlash('success', 'Employee deleted successfully.');
        } else {
            $this->setFlash('error', 'Failed to delete employee.');
        }
        $this->redirect($this->getBasePath() . '/employees/index');
    }

    private function validatePost(): ?array {
        $required = ['first_name', 'last_name', 'site_id', 'role_id', 'shift_id', 'status'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) return null;
        }
        return [
            'first_name'  => $this->sanitize($_POST['first_name']),
            'middle_name' => $this->sanitize($_POST['middle_name'] ?? ''),
            'last_name'   => $this->sanitize($_POST['last_name']),
            'site_id'     => (int)$_POST['site_id'],
            'role_id'     => (int)$_POST['role_id'],
            'shift_id'    => (int)$_POST['shift_id'],
            'status'      => $this->sanitize($_POST['status']),
            'photo'       => null, // handled separately
        ];
    }

    private function handlePhotoUpload(): ?string {
        if (empty($_FILES['photo']['name'])) return null;

        $file     = $_FILES['photo'];
        $allowed  = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize  = 3 * 1024 * 1024; // 3 MB

        if ($file['error'] !== UPLOAD_ERR_OK) return null;
        if (!in_array($file['type'], $allowed)) return null;
        if ($file['size'] > $maxSize) return null;

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'emp_' . uniqid() . '.' . strtolower($ext);
        $dest     = __DIR__ . '/../assets/uploads/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $filename;
        }
        return null;
    }
}
