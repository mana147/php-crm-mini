<?php

require_once dirname(__DIR__) . '/app/config/app.php';
require_once dirname(__DIR__) . '/app/config/database.php';
require_once dirname(__DIR__) . '/app/helpers/functions.php';
require_once dirname(__DIR__) . '/app/helpers/auth.php';

// Load controllers
require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/DashboardController.php';
require_once dirname(__DIR__) . '/app/controllers/LeadController.php';
require_once dirname(__DIR__) . '/app/controllers/StudentController.php';
require_once dirname(__DIR__) . '/app/controllers/AppointmentController.php';
require_once dirname(__DIR__) . '/app/controllers/TaskController.php';
require_once dirname(__DIR__) . '/app/controllers/NoteController.php';

// Load models
require_once dirname(__DIR__) . '/app/models/UserModel.php';
require_once dirname(__DIR__) . '/app/models/LeadModel.php';
require_once dirname(__DIR__) . '/app/models/StudentModel.php';
require_once dirname(__DIR__) . '/app/models/AppointmentModel.php';
require_once dirname(__DIR__) . '/app/models/TaskModel.php';
require_once dirname(__DIR__) . '/app/models/NoteModel.php';

$page   = $_GET['page']   ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// Public routes (no auth required)
if ($page === 'login') {
    AuthController::login();
    exit;
}
if ($page === 'logout') {
    AuthController::logout();
    exit;
}

// All other routes require login
require_login();

$routes = [
    'dashboard'          => [DashboardController::class,   'index'],
    'leads'              => [LeadController::class,         'index'],
    'lead_create'        => [LeadController::class,         'create'],
    'lead_edit'          => [LeadController::class,         'edit'],
    'lead_delete'        => [LeadController::class,         'delete'],
    'lead_show'          => [LeadController::class,         'show'],
    'students'           => [StudentController::class,      'index'],
    'student_create'     => [StudentController::class,      'create'],
    'student_edit'       => [StudentController::class,      'edit'],
    'student_delete'     => [StudentController::class,      'delete'],
    'student_show'       => [StudentController::class,      'show'],
    'appointments'       => [AppointmentController::class,  'index'],
    'appointment_create' => [AppointmentController::class,  'create'],
    'appointment_edit'   => [AppointmentController::class,  'edit'],
    'appointment_delete' => [AppointmentController::class,  'delete'],
    'tasks'              => [TaskController::class,          'index'],
    'task_create'        => [TaskController::class,          'create'],
    'task_edit'          => [TaskController::class,          'edit'],
    'task_delete'        => [TaskController::class,          'delete'],
    'task_done'          => [TaskController::class,          'markDone'],
    'note_create'        => [NoteController::class,          'create'],
    'note_delete'        => [NoteController::class,          'delete'],
];

if (isset($routes[$page])) {
    [$class, $method] = $routes[$page];
    $class::$method();
} else {
    http_response_code(404);
    echo '<h1>404 — Trang không tồn tại</h1>';
}
