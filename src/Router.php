<?php

class Router {
    /** Map route key -> [ControllerClass, method] */
    private static array $routes = [
        'dashboard'     => ['DashboardController',     'index'],
        'today'         => ['DashboardController',     'today'],
        'agenda'        => ['AgendaController',        'index'],
        'roadmap'       => ['RoadmapController',       'index'],
        'objectives'    => ['ObjectivesController',    'index'],
        'tasks'         => ['TasksController',         'index'],
        'task'          => ['TasksController',         'show'],
        'linkedin'      => ['LinkedinController',      'index'],
        'resume'        => ['ResumeController',        'index'],
        'content'       => ['ContentController',       'index'],
        'networking'    => ['NetworkingController',    'index'],
        'jobs'          => ['JobsController',          'index'],
        'interviews'    => ['InterviewsController',    'index'],
        'metrics'       => ['MetricsController',       'index'],
        'notifications' => ['NotificationsController', 'index'],
        'settings'      => ['SettingsController',      'index'],
    ];

    public static function dispatch(): void {
        $route = $_GET['r'] ?? 'dashboard';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // POST actions handler (single endpoint)
        if ($method === 'POST') {
            ActionsController::handle();
            return;
        }

        // JSON API endpoints
        if (str_starts_with($route, 'api/')) {
            ApiController::handle(substr($route, 4));
            return;
        }

        if (!isset(self::$routes[$route])) {
            http_response_code(404);
            $route = 'dashboard';
        }
        [$class, $fn] = self::$routes[$route];
        if (!class_exists($class)) {
            require_once __DIR__ . '/controllers/' . $class . '.php';
        }
        (new $class())->$fn();
    }
}
