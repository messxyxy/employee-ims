<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/SiteModel.php';

class SiteController extends BaseController {

    private SiteModel $model;

    public function __construct() {
        $this->model = new SiteModel();
    }

    public function index(): void {
        $sites = $this->model->getAll();
        $this->render('sites/index', compact('sites'));
    }

    public function store(): void {
        $name = $this->sanitize($_POST['site_name'] ?? '');
        if (empty($name)) {
            $this->setFlash('error', 'Site name is required.');
        } elseif ($this->model->nameExists($name)) {
            $this->setFlash('error', 'Site name already exists.');
        } elseif ($this->model->create($name)) {
            $this->setFlash('success', 'Site added successfully.');
        } else {
            $this->setFlash('error', 'Failed to add site.');
        }
        $this->redirect($this->getBasePath() . '/sites/index');
    }

    public function update(int $id): void {
        $name = $this->sanitize($_POST['site_name'] ?? '');
        if (empty($name)) {
            $this->setFlash('error', 'Site name is required.');
        } elseif ($this->model->nameExists($name, $id)) {
            $this->setFlash('error', 'Site name already exists.');
        } elseif ($this->model->update($id, $name)) {
            $this->setFlash('success', 'Site updated successfully.');
        } else {
            $this->setFlash('error', 'Failed to update site.');
        }
        $this->redirect($this->getBasePath() . '/sites/index');
    }

    public function delete(int $id): void {
        $result = $this->model->delete($id);
        $this->setFlash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect($this->getBasePath() . '/sites/index');
    }

    // Unused stubs required by router
    public function create(): void { $this->redirect($this->getBasePath() . '/sites/index'); }
    public function edit(int $id): void { $this->redirect($this->getBasePath() . '/sites/index'); }
    public function view(int $id): void { $this->redirect($this->getBasePath() . '/sites/index'); }
}
