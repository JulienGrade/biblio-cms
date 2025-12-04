<?php

use JetBrains\PhpStorm\NoReturn;

require_once __DIR__ . '/../Service/AuthService.php';

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $userRepository = new UserRepository();
        $this->authService = new AuthService($userRepository);
    }

    public function afficherFormulaireInscription(?string $message = ""): void
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Inscription</title>
        </head>
        <body>
        <h2>Inscription</h2>
        <p><?php echo $message; ?></p>
        <form method="post" action="inscription.php">
            Nom d'utilisateur: <input type="text" name="nomUtilisateur" required><br>
            Mot de passe: <input type="password" name="motDePasse" required><br>
            <input type="submit" value="S'inscrire">
        </form>
        <p>Déjà inscrit? <a href='connexion.php'>Connectez-vous ici</a></p>
        </body>
        </html>
        <?php
    }

    public function traiterInscription(): void
    {
        $nomUtilisateur = $_POST['nomUtilisateur'] ?? '';
        $motDePasse = $_POST['motDePasse'] ?? '';

        $message = "";
        try {
            if ($this->authService->register($nomUtilisateur, $motDePasse)) {
                $message = "Inscription réussie. <a href='./../Pages/connexion.php'>Connectez-vous ici</a>";
            } else {
                $message = "Erreur lors de l'inscription.";
            }
        } catch (RuntimeException $e) {
            $message = $e->getMessage();
        }

        $this->afficherFormulaireInscription($message);
    }

    public function afficherFormulaireConnexion(?string $message = ""): void
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Connexion</title>
        </head>
        <body>
        <h2>Connexion</h2>
        <p><?php echo $message; ?></p>
        <form method="post" action="./../Pages/connexion.php">
            Nom d'utilisateur: <input type="text" name="nomUtilisateur" required><br>
            Mot de passe: <input type="password" name="motDePasse" required><br>
            <input type="submit" value="Se connecter">
        </form>
        <p>Nouvel utilisateur? <a href='./../Pages/inscription.php'>Inscrivez-vous ici</a></p>
        <p><a href="./../index.php">Retour aux articles</a></p>
        </body>
        </html>
        <?php
    }

    public function traiterConnexion(): void
    {
        $nomUtilisateur = $_POST['nomUtilisateur'] ?? '';
        $motDePasse = $_POST['motDePasse'] ?? '';

        if ($this->authService->login($nomUtilisateur, $motDePasse)) {
            $message = "Connexion réussie. Bienvenue, " . htmlspecialchars($nomUtilisateur) . " !";
        } else {
            $message = "Échec de la connexion. Veuillez vérifier vos identifiants.";
        }

        $this->afficherFormulaireConnexion($message);
    }

    #[NoReturn] public function deconnexion(): void
    {
        $this->authService->logout();
        header('Location: ../index.php');
        exit;
    }
}
