<?php

namespace TicketApp\Controllers;

class HomeController
{
    private $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index()
    {
        $twig = $this->app->getTwig();
        echo $twig->render('pages/landing.html.twig');
    }
}
