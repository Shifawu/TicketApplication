<?php

namespace TicketApp\Controllers;

class DashboardController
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

        $stats = [
            'total' => count($userTickets),
            'open' => count(array_filter($userTickets, function($t) { return $t['status'] === 'open'; })),
            'in_progress' => count(array_filter($userTickets, function($t) { return $t['status'] === 'in_progress'; })),
            'closed' => count(array_filter($userTickets, function($t) { return $t['status'] === 'closed'; }))
        ];

        $twig = $this->app->getTwig();
        echo $twig->render('pages/dashboard.html.twig', [
            'user_name' => $_SESSION['user_name'],
            'stats' => $stats
        ]);
    }
}
