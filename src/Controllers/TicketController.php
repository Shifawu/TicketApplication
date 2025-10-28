<?php

namespace TicketApp\Controllers;

class TicketController
{
    private $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index()
    {
        $tickets = json_decode(file_get_contents($this->app->getDataPath() . '/tickets.json'), true);
        $userId = $_SESSION['user_id'];

        $userTickets = array_filter($tickets, function($ticket) use ($userId) {
            return $ticket['user_id'] == $userId;
        });

        usort($userTickets, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        $success = $_GET['success'] ?? null;

        $twig = $this->app->getTwig();
        echo $twig->render('pages/tickets.html.twig', [
            'tickets' => $userTickets,
            'success' => $success
        ]);
    }

    public function showCreate()
    {
        $twig = $this->app->getTwig();
        echo $twig->render('pages/ticket-form.html.twig', [
            'action' => 'create',
            'ticket' => null
        ]);
    }

    public function create()
    {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status = $_POST['status'] ?? '';
        $priority = $_POST['priority'] ?? 'medium';
        $errors = [];

        if (empty($title)) {
            $errors['title'] = 'Title is required';
        }
        if (empty($status)) {
            $errors['status'] = 'Status is required';
        } elseif (!in_array($status, ['open', 'in_progress', 'closed'])) {
            $errors['status'] = 'Invalid status. Must be open, in_progress, or closed';
        }

        if (empty($errors)) {
            $tickets = json_decode(file_get_contents($this->app->getDataPath() . '/tickets.json'), true);
            $maxId = 0;
            foreach ($tickets as $ticket) {
                if ($ticket['id'] > $maxId) {
                    $maxId = $ticket['id'];
                }
            }

            $newTicket = [
                'id' => $maxId + 1,
                'title' => $title,
                'description' => $description,
                'status' => $status,
                'priority' => $priority,
                'created_at' => date('Y-m-d H:i:s'),
                'user_id' => $_SESSION['user_id']
            ];

            $tickets[] = $newTicket;
            file_put_contents($this->app->getDataPath() . '/tickets.json', json_encode($tickets, JSON_PRETTY_PRINT));

            header('Location: /tickets?success=created');
            exit;
        }

        $twig = $this->app->getTwig();
        echo $twig->render('pages/ticket-form.html.twig', [
            'action' => 'create',
            'errors' => $errors,
            'ticket' => [
                'title' => $title,
                'description' => $description,
                'status' => $status,
                'priority' => $priority
            ]
        ]);
    }

    public function showEdit($id)
    {
        $tickets = json_decode(file_get_contents($this->app->getDataPath() . '/tickets.json'), true);
        $ticket = null;

        foreach ($tickets as $t) {
            if ($t['id'] == $id && $t['user_id'] == $_SESSION['user_id']) {
                $ticket = $t;
                break;
            }
        }

        if (!$ticket) {
            header('Location: /tickets');
            exit;
        }

        $twig = $this->app->getTwig();
        echo $twig->render('pages/ticket-form.html.twig', [
            'action' => 'edit',
            'ticket' => $ticket
        ]);
    }

    public function update($id)
    {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status = $_POST['status'] ?? '';
        $priority = $_POST['priority'] ?? 'medium';
        $errors = [];

        if (empty($title)) {
            $errors['title'] = 'Title is required';
        }
        if (empty($status)) {
            $errors['status'] = 'Status is required';
        } elseif (!in_array($status, ['open', 'in_progress', 'closed'])) {
            $errors['status'] = 'Invalid status. Must be open, in_progress, or closed';
        }

        if (empty($errors)) {
            $tickets = json_decode(file_get_contents($this->app->getDataPath() . '/tickets.json'), true);
            $updated = false;

            foreach ($tickets as &$ticket) {
                if ($ticket['id'] == $id && $ticket['user_id'] == $_SESSION['user_id']) {
                    $ticket['title'] = $title;
                    $ticket['description'] = $description;
                    $ticket['status'] = $status;
                    $ticket['priority'] = $priority;
                    $updated = true;
                    break;
                }
            }

            if ($updated) {
                file_put_contents($this->app->getDataPath() . '/tickets.json', json_encode($tickets, JSON_PRETTY_PRINT));
                header('Location: /tickets?success=updated');
                exit;
            }
        }

        $twig = $this->app->getTwig();
        echo $twig->render('pages/ticket-form.html.twig', [
            'action' => 'edit',
            'errors' => $errors,
            'ticket' => [
                'id' => $id,
                'title' => $title,
                'description' => $description,
                'status' => $status,
                'priority' => $priority
            ]
        ]);
    }

    public function delete($id)
    {
        $tickets = json_decode(file_get_contents($this->app->getDataPath() . '/tickets.json'), true);
        $newTickets = [];

        foreach ($tickets as $ticket) {
            if (!($ticket['id'] == $id && $ticket['user_id'] == $_SESSION['user_id'])) {
                $newTickets[] = $ticket;
            }
        }

        file_put_contents($this->app->getDataPath() . '/tickets.json', json_encode($newTickets, JSON_PRETTY_PRINT));
        header('Location: /tickets?success=deleted');
        exit;
    }
}
