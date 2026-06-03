<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/RoleModel.php';

class RoleController extends BaseController {

    private RoleModel $model;

    public function __construct() {
        $this->model = new RoleModel();
    }

    public function index(): void {
        $roles = $this->model->getAll();
        $this->render('roles/index', compact('roles'));
    }

    public function store(): void {
        $name = $this->sanitize($_POST['role_name'] ?? '');
        if (empty($name)) {
            $this->setFlash('error', 'Role name is required.');
        } elseif ($this->model->nameExists($name)) {
            $this->setFlash('error', 'Role name already exists.');
        } elseif ($this->model->create($name)) {
            $this->setFlash('success', 'Role added successfully.');
        } else {
            $this->setFlash('error', 'Failed to add role.');
        }
        $this->redirect($this->getBasePath() . '/roles/index');
    }

    public function update(int $id): void {
        $name = $this->sanitize($_POST['role_name'] ?? '');
        if (empty($name)) {
            $this->setFlash('error', 'Role name is required.');
        } elseif ($this->model->nameExists($name, $id)) {
            $this->setFlash('error', 'Role name already exists.');
        } elseif ($this->model->update($id, $name)) {
            $this->setFlash('success', 'Role updated successfully.');
        } else {
            $this->setFlash('error', 'Failed to update role.');
        }
        $this->redirect($this->getBasePath() . '/roles/index');
    }

    public function delete(int $id): void {
        $result = $this->model->delete($id);
        $this->setFlash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect($this->getBasePath() . '/roles/index');
    }

    public function create(): void { $this->redirect($this->getBasePath() . '/roles/index'); }
    public function edit(int $id): void { $this->redirect($this->getBasePath() . '/roles/index'); }
    public function view(int $id): void { $this->redirect($this->getBasePath() . '/roles/index'); }
}
