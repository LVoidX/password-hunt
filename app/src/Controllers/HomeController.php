<?php

namespace App\Controllers;

class HomeController
{
    public function home($vars = [])
    {
        echo "Welcome home!<br>";

        if (isset($_SESSION['username'])) {
            echo 'Logged in as ' . htmlspecialchars($_SESSION['username']) . '<br>';
        } else {
            echo 'Not logged in<br>';
        }

        echo '<form method="post" action="/logout"><button type="submit">Log out</button></form>';
    }
}
