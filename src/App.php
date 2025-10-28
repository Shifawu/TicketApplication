<?php

namespace TicketApp;

class App
{
    private $twig;
    private $dataPath;

    public function __construct()
    {
        session_start();
        
        $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
        $this->twig = new \Twig\Environment($loader, [
            'cache' => false,
            'debug' => true,
        ]);
        
        $this->dataPath = __DIR__ . '/../data';
        $this->initializeData();
    }

    private function initializeData()
    {
        if (!file_exists($this->dataPath)) {
            mkdir($this->dataPath, 0777, true);
        }

        if (!file_exists($this->dataPath . '/users.json')) {
            $users = [
                [
                    'id' => 1,
                    'email' => 'demo@ticketapp.com',
                    'password' => password_hash('demo123', PASSWORD_DEFAULT),
                    'name' => 'Demo User'
                ]
            ];
            file_put_contents($this->dataPath . '/users.json', json_encode($users, JSON_PRETTY_PRINT));
        }

        if (!file_exists($this->dataPath . '/tickets.json')) {
            $tickets = [
                [
                    'id' => 1,
                    'title' => 'Setup development environment',
                    'description' => 'Install required dependencies and configure the project',
                    'status' => 'closed',
                    'priority' => 'high',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => 1
                ],
                [
                    'id' => 2,
                    'title' => 'Design landing page',
                    'description' => 'Create wireframes and mockups for the landing page',
                    'status' => 'in_progress',
                    'priority' => 'medium',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => 1
                ],
                [
                    'id' => 3,
                    'title' => 'Implement authentication',
                    'description' => 'Build login and signup functionality with validation',
                    'status' => 'open',
                    'priority' => 'high',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => 1
                ]
            ];
            file_put_contents($this->dataPath . '/tickets.json', json_encode($tickets, JSON_PRETTY_PRINT));
        }
    }

    public function getTwig()
    {
        return $this->twig;
    }

    public function getDataPath()
    {
        return $this->dataPath;
    }

    public function run()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($uri) {
            case '/':
                $controller = new Controllers\HomeController($this);
                $controller->index();
                break;

            case '/auth/login':
                $controller = new Controllers\AuthController($this);
                if ($method === 'POST') {
                    $controller->login();
                } else {
                    $controller->showLogin();
                }
                break;

            case '/auth/signup':
                $controller = new Controllers\AuthController($this);
                if ($method === 'POST') {
                    $controller->signup();
                } else {
                    $controller->showSignup();
                }
                break;

            case '/auth/logout':
                $controller = new Controllers\AuthController($this);
                $controller->logout();
                break;

            case '/dashboard':
                $middleware = new Middleware\AuthMiddleware();
                if ($middleware->check()) {
                    $controller = new Controllers\DashboardController($this);
                    $controller->index();
                } else {
                    header('Location: /auth/login?error=unauthorized');
                    exit;
                }
                break;

            case '/tickets':
                $middleware = new Middleware\AuthMiddleware();
                if ($middleware->check()) {
                    $controller = new Controllers\TicketController($this);
                    $controller->index();
                } else {
                    header('Location: /auth/login?error=unauthorized');
                    exit;
                }
                break;

            case '/tickets/create':
                $middleware = new Middleware\AuthMiddleware();
                if ($middleware->check()) {
                    $controller = new Controllers\TicketController($this);
                    if ($method === 'POST') {
                        $controller->create();
                    } else {
                        $controller->showCreate();
                    }
                } else {
                    header('Location: /auth/login?error=unauthorized');
                    exit;
                }
                break;

            case (preg_match('/^\/tickets\/(\d+)\/edit$/', $uri, $matches) ? true : false):
                $middleware = new Middleware\AuthMiddleware();
                if ($middleware->check()) {
                    $controller = new Controllers\TicketController($this);
                    if ($method === 'POST') {
                        $controller->update($matches[1]);
                    } else {
                        $controller->showEdit($matches[1]);
                    }
                } else {
                    header('Location: /auth/login?error=unauthorized');
                    exit;
                }
                break;

            case (preg_match('/^\/tickets\/(\d+)\/delete$/', $uri, $matches) ? true : false):
                $middleware = new Middleware\AuthMiddleware();
                if ($middleware->check()) {
                    $controller = new Controllers\TicketController($this);
                    $controller->delete($matches[1]);
                } else {
                    header('Location: /auth/login?error=unauthorized');
                    exit;
                }
                break;

            default:
                http_response_code(404);
                echo $this->twig->render('pages/404.html.twig');
                break;
        }
    }
}
