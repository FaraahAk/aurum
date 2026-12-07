<?php
class AuthController extends Controller
{
    public function login(): void
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['mot_de_passe'] ?? '';

            $user = (new UserModel())->findByEmail($email);
            if ($user && password_verify($password, $user['mot_de_passe'])) {
                unset($user['mot_de_passe']);
                $_SESSION['user'] = $user;
                if ($user['role'] === 'admin') {
                    $this->redirect('index.php?controller=admin&action=produits');
                }
                $this->redirect('index.php?controller=shop&action=index');
            } else {
                $error = "Adresse e-mail ou mot de passe incorrect.";
            }
        }

        $this->render('auth/login', [
            'title' => 'Connexion — Aurum Bijoux',
            'error' => $error,
        ]);
    }

    public function register(): void
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            $adresse = trim($_POST['adresse'] ?? '');
            $password = $_POST['mot_de_passe'] ?? '';

            $userModel = new UserModel();
            if ($userModel->findByEmail($email)) {
                $error = "Un compte existe déjà avec cette adresse e-mail.";
            } elseif (strlen($password) < 4) {
                $error = "Le mot de passe doit contenir au moins 4 caractères.";
            } else {
                $userModel->create([
                    'nom' => $nom,
                    'email' => $email,
                    'mot_de_passe' => password_hash($password, PASSWORD_DEFAULT),
                    'telephone' => $telephone,
                    'adresse' => $adresse,
                    'role' => 'client',
                ]);
                $this->redirect('index.php?controller=auth&action=login&msg=registered');
            }
        }

        $this->render('auth/register', [
            'title' => 'Créer un compte — Aurum Bijoux',
            'error' => $error,
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        $this->redirect('index.php?controller=shop&action=index');
    }
}
