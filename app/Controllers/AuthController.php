<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

final class AuthController
{
    public function __construct(private User $users) {}

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        verify_csrf();

        $prenom = trim((string) ($_POST['prenom'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['mot_de_passe'] ?? '');
        $confirmation = (string) ($_POST['confirmation'] ?? '');

        if ($prenom === '' || mb_strlen($prenom) > 100) {
            flash('error', 'Le prénom est obligatoire (100 caractères maximum).');
            redirect('inscription.php');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            flash('error', 'Adresse e-mail invalide.');
            redirect('inscription.php');
        }
        if (strlen($password) < 8) {
            flash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            redirect('inscription.php');
        }
        if ($password !== $confirmation) {
            flash('error', 'Les deux mots de passe ne correspondent pas.');
            redirect('inscription.php');
        }
        if ($this->users->emailExists($email)) {
            flash('error', 'Cette adresse e-mail est déjà utilisée.');
            redirect('inscription.php');
        }

        $id = $this->users->create($prenom, $email, $password);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['user_prenom'] = $prenom;
        $_SESSION['user_email'] = mb_strtolower($email);
        redirect('mes-signalements.php');
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        verify_csrf();

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['mot_de_passe'] ?? '');
        $user = $this->users->findByEmail($email);

        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            flash('error', 'E-mail ou mot de passe incorrect.');
            redirect('connexion.php');
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_email'] = $user['email'];
        redirect('mes-signalements.php');
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }
        verify_csrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('connexion.php');
    }
}
