<?php

require_once './../Controller/AuthController.php';

$controller = new AuthController();

if (isset($_GET['logout'])) {
    $controller->deconnexion();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->traiterConnexion();
} else {
    $controller->afficherFormulaireConnexion();
}


