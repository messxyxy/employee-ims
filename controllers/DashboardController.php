<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/EmployeeModel.php';

class DashboardController extends BaseController {

    private EmployeeModel $model;

    public function __construct() {
        $this->model = new EmployeeModel();
    }

    public function index(): void {
        $totalEmployees  = $this->model->countAll();
        $activeEmployees = $this->model->countByStatus('Active');
        $inactiveCount   = $this->model->countByStatus('Inactive');
        $resignedCount   = $this->model->countByStatus('Resigned');
        $leaveCount      = $this->model->countByStatus('Leave');
        $bySite          = $this->model->countBySite();
        $byRole          = $this->model->countByRole();
        $recentEmployees = $this->model->getRecent(5);

        $this->render('dashboard/index', compact(
            'totalEmployees', 'activeEmployees', 'inactiveCount',
            'resignedCount', 'leaveCount', 'bySite', 'byRole', 'recentEmployees'
        ));
    }
}
