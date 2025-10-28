<?php

namespace TicketApp\Controllers;

class AuthController
{
    private $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function showLogin()
    {
        $twig = $this->app->getTwig();
        $error = $_GET['error'] ?? null;
        $message = '';

        if ($error === 'unauthorized') {
            $message = 'Your session has expired — please log in again.';
        }

        echo $twig->render('pages/login.html.twig', [
            'error' => $message
        ]);
    }

    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $errors = [];

        if (empty($email)) {
            $errors['email'] = 'Email is required';
        }
        if (empty($password)) {
            $errors['password'] = 'Password is required';
        }

        if (empty($errors)) {
            $users = json_decode(file_get_contents($this->app->getDataPath() . '/users.json'), true);
            $user = null;

            foreach ($users as $u) {
                if ($u['email'] === $email) {
                    $user = $u;
                    break;
                }
            }

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['ticketapp_session'] = bin2hex(random_bytes(32));

                header('Location: /dashboard');
                exit;
            } else {
                $errors['general'] = 'Invalid email or password';
            }
        }

        $twig = $this->app->getTwig();
        echo $twig->render('pages/login.html.twig', [
            'errors' => $errors,
            'email' => $email
        ]);
    }

    public function showSignup()
    {
        $twig = $this->app->getTwig();
        echo $twig->render('pages/signup.html.twig');
    }

    public function signup()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $errors = [];

        if (empty($name)) {
            $errors['name'] = 'Name is required';
        }
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address';
        }
        if (empty($password)) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters';
        }
        if ($password !== $confirmPassword) {
            $errors['confirm_password'] = 'Passwords do not match';
        }

        if (empty($errors)) {
            $users = json_decode(file_get_contents($this->app->getDataPath() . '/users.json'), true);

            foreach ($users as $u) {
                if ($u['email'] === $email) {
                    $errors['email'] = 'Email already exists';
                    break;
                }
            }

            if (empty($errors)) {
                $newUser = [
                    'id' => count($users) + 1,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'name' => $name
                ];
                $users[] = $newUser;
                file_put_contents($this->app->getDataPath() . '/users.json', json_encode($users, JSON_PRETTY_PRINT));

                $_SESSION['user_id'] = $newUser['id'];
                $_SESSION['user_email'] = $newUser['email'];
                $_SESSION['user_name'] = $newUser['name'];
                $_SESSION['ticketapp_session'] = bin2hex(random_bytes(32));

                header('Location: /dashboard');
                exit;
            }
        }

        $twig = $this->app->getTwig();
        echo $twig->render('pages/signup.html.twig', [
            'errors' => $errors,
            'name' => $name,
            'email' => $email
        ]);
    }

    public function logout()
    {
        session_destroy();
        header('Location: /');
        exit;
    }
}
