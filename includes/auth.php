<?php

function require_admin(): void
{
    if (!isset($_SESSION['admin'])) {
        header('Location: login.php');
        exit();
    }
}
