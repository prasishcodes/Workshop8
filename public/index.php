<?php


require __DIR__ . '/../vendor/autoload.php';

use Jenssegers\Blade\Blade;

// Blade setup
$views = __DIR__ . '/../app/views';
$cache = __DIR__ . '/../cache/views';
$blade = new Blade($views, $cache);

// Load controller
require_once __DIR__ . '/../app/controllers/StudentController.php';

$controller = new StudentController();

// Simple routing
$page = $_GET['page'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($page) {
    case 'index':
        $result = $controller->index();
        break;

    case 'create':
        $result = $controller->create();
        break;

    case 'store':
        $controller->store();
        break; // no view needed

    case 'edit':
        if ($id) {
            $result = $controller->edit($id);
        } else {
            die("Missing ID");
        }
        break;

    case 'update':
        if ($id) {
            $controller->update($id);
        } else {
            die("Missing ID");
        }
        break;

    case 'delete':
        if ($id) {
            $controller->delete($id);
        } else {
            die("Missing ID");
        }
        break;

    default:
        $result = $controller->index();
        break;
}

// If we have a view to render
if (isset($result['view'])) {
    echo $blade->render($result['view'], $result['data']);
} 