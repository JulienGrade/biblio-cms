<?php

require_once __DIR__ . '/../Repository/UserRepository.php';

class AuthService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userRepository = $userRepository;
    }

    public function register(string $username, string $plainPassword): bool
    {
        // Vérifier que l'utilisateur n'existe pas déjà
        $existing = $this->userRepository->findByUsername($username);
        if ($existing !== null) {
            throw new RuntimeException("Ce nom d'utilisateur est déjà utilisé.");
        }

        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $user = new User($username, $hash);
        return $this->userRepository->save($user);
    }

    public function login(string $username, string $plainPassword): bool
    {
        $user = $this->userRepository->findByUsername($username);
        if ($user === null) {
            return false;
        }

        if (!$user->verifyPassword($plainPassword)) {
            return false;
        }

        $_SESSION['user_id'] = $user->getId();
        $_SESSION['username'] = $user->getUsername();
        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function getCurrentUsername(): ?string
    {
        return $_SESSION['username'] ?? null;
    }
}
