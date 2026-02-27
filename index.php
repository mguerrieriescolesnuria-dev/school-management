<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Presentation\Controller\HomeController;

// Usamos sesion para almacenar datos del frontend basico sin base de datos.
session_start();

// Front controller: una sola entrada para todas las peticiones HTTP.
$controller = new HomeController();
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Rutas POST para acciones de alta simples.
if ($method === 'POST') {
    if ($path === '/student') {
        $controller->addStudent($_POST);
        // Redirect-After-Post: evita reenvios al refrescar la pagina.
        header('Location: /student?ok=student');
        exit;
    }

    if ($path === '/teacher') {
        $controller->addTeacher($_POST);
        header('Location: /teacher?ok=teacher');
        exit;
    }

    if ($path === '/course') {
        $controller->addCourse($_POST);
        header('Location: /course?ok=course');
        exit;
    }

    if ($path === '/subject') {
        $controller->addSubject($_POST);
        header('Location: /subject?ok=subject');
        exit;
    }

    if ($path === '/enroll') {
        $controller->addEnrollment($_POST);
        header('Location: /enroll?ok=enroll');
        exit;
    }
}

// Tabla de rutas GET -> metodo del controlador.
$routes = [
    '/' => 'home',
    '/student' => 'student',
    '/teacher' => 'teacher',
    '/department' => 'department',
    '/course' => 'course',
    '/subject' => 'subject',
    '/enroll' => 'enroll',
];

// Respuesta 404 controlada para rutas no registradas.
if (!array_key_exists($path, $routes)) {
    http_response_code(404);
    echo $controller->notFound($path);
    exit;
}

$action = $routes[$path];
echo $controller->{$action}();
