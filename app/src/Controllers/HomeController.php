<?php

namespace App\Controllers;

class HomeController
{
    public function home($vars = [])
    {
        $username = $_SESSION['username'] ?? null;

        require __DIR__ . '/../Views/home/index.php';
    }
}
