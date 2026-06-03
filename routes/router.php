<?php
require_once __DIR__ . '/../controllers/DashboardController.php';
require_once __DIR__ . '/../controllers/EmployeeController.php';
require_once __DIR__ . '/../controllers/SiteController.php';
require_once __DIR__ . '/../controllers/RoleController.php';
require_once __DIR__ . '/../controllers/ShiftController.php';

class Router {
    public static function dispatch(string $path, string $method): void {
        $segments = explode('/', $path);
        $resource = $segments[0] ?? 'dashboard';
        $action   = $segments[1] ?? 'index';
        $id       = $segments[2] ?? null;

        switch ($resource) {
            case 'dashboard':
            case '':
                $c = new DashboardController();
                $c->index();
                break;

            case 'employees':
                $c = new EmployeeController();
                self::handleCrud($c, $action, $id, $method);
                break;

            case 'sites':
                $c = new SiteController();
                self::handleCrud($c, $action, $id, $method);
                break;

            case 'roles':
                $c = new RoleController();
                self::handleCrud($c, $action, $id, $method);
                break;

            case 'shifts':
                $c = new ShiftController();
                self::handleCrud($c, $action, $id, $method);
                break;

            default:
                http_response_code(404);
                echo '<h1>404 Not Found</h1>';
        }
    }

    private static function handleCrud($controller, string $action, ?string $id, string $method): void {
        switch ($action) {
            case 'index':
            case '':
                $controller->index();
                break;
            case 'create':
                $controller->create();
                break;
            case 'store':
                $controller->store();
                break;
            case 'edit':
                $controller->edit((int)$id);
                break;
            case 'update':
                $controller->update((int)$id);
                break;
            case 'delete':
                $controller->delete((int)$id);
                break;
            case 'view':
                $controller->view((int)$id);
                break;
            default:
                http_response_code(404);
                echo '<h1>404 Not Found</h1>';
        }
    }
}
