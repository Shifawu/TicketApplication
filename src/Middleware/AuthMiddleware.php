<?php

namespace TicketApp\Middleware;

class AuthMiddleware
{
    public function check()
    {
        return isset($_SESSION['user_id']) && isset($_SESSION['ticketapp_session']);
    }

    public function getUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public function getSession()
    {
        return $_SESSION['ticketapp_session'] ?? null;
    }
}
