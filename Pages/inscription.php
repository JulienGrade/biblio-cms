<?php

require_once './../Controller/AuthController.php';

$controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->traiterInscription();
} else {
    $controller->afficherFormulaireInscription();
}
