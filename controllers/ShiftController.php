<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ShiftModel.php';

class ShiftController extends BaseController {

    private ShiftModel $model;

    public function __construct() {
        $this->model = new ShiftModel();
    }

    public function index(): void {
        $shifts = $this->model->getAll();
        $this->render('shifts/index', compact('shifts'));
    }

    public function store(): void {
        $name = $this->sanitize($_POST['shift_name'] ?? '');
        if (empty($name)) {
            $this->setFlash('error', 'Shift name is required.');
        } elseif ($this->model->nameExists($name)) {
            $this->setFlash('error', 'Shift name already exists.');
        } elseif ($this->model->create($name)) {
            $this->setFlash('success', 'Shift added successfully.');
        } else {
            $this->setFlash('error', 'Failed to add shift.');
        }
        $this->redirect($this->getBasePath() . '/shifts/index');
    }

    public function update(int $id): void {
        $name = $this->sanitize($_POST['shift_name'] ?? '');
        if (empty($name)) {
            $this->setFlash('error', 'Shift name is required.');
        } elseif ($this->model->nameExists($name, $id)) {
            $this->setFlash('error', 'Shift name already exists.');
        } elseif ($this->model->update($id, $name)) {
            $this->setFlash('success', 'Shift updated successfully.');
        } else {
            $this->setFlash('error', 'Failed to update shift.');
        }
        $this->redirect($this->getBasePath() . '/shifts/index');
    }

    public function delete(int $id): void {
        $result = $this->model->delete($id);
        $this->setFlash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect($this->getBasePath() . '/shifts/index');
    }

    public function create(): void { $this->redirect($this->getBasePath() . '/shifts/index'); }
    public function edit(int $id): void { $this->redirect($this->getBasePath() . '/shifts/index'); }
    public function view(int $id): void { $this->redirect($this->getBasePath() . '/shifts/index'); }
}
