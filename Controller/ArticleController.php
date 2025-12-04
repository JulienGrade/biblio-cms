<?php

require_once __DIR__ . '/../Repository/ArticleRepository.php';
require_once __DIR__ . '/../Repository/UserRepository.php';
require_once __DIR__ . '/../Service/AuthService.php';

class ArticleController
{
    private ArticleRepository $articleRepository;
    private AuthService $authService;

    public function __construct()
    {
        $userRepository = new UserRepository();
        $this->authService = new AuthService($userRepository);
        $this->articleRepository = new ArticleRepository();
    }

    public function afficherListeArticles(): void
    {
        $articles = $this->articleRepository->findAll();
        $estConnecte = $this->authService->isAuthenticated();
        $username = $this->authService->getCurrentUsername();
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Bibliotheque de Valenciennes - Articles</title>
        </head>
        <body>
        <h1>Articles</h1>

        <?php if ($estConnecte): ?>
            <p>
                Connecte en tant que
                <strong><?php echo htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
            </p>
            <p><a href="./../Pages/connexion.php?logout=1">Se deconnecter</a></p>
        <?php else: ?>
            <p>
                <a href="./../Pages/inscription.php">Inscription</a> |
                <a href="./../Pages/connexion.php">Connexion</a>
            </p>
        <?php endif; ?>

        <ul>
            <?php foreach ($articles as $article): ?>
                <li>
                    <h2><?php echo htmlspecialchars($article->getTitre(), ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p><?php echo nl2br(htmlspecialchars($article->getContenu(), ENT_QUOTES, 'UTF-8')); ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
        </body>
        </html>
        <?php
    }
}
