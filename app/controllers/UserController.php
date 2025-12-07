<?php

require_once './app/utils/Render.php';

class UserController
{
    use Render;
    public function index(): void
    {
    $userModel = new UserModel();
    $users = $userModel->getAllUsers();

    $data = [
    'title' => 'Liste des utilisateurs',
    'users' => $users
    ];

    $this->renderView('user/all', $data);
    }

public function register(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $prenom = trim($_POST['prenom']);
        $nom = trim($_POST['nom']);
        $email = trim($_POST['email']);
        $motdepasse = trim($_POST['motdepasse']);

        $userModel = new UserModel();

        if (!$userModel->createUser($prenom, $nom, $email, $motdepasse)) {
            $this->renderView('user/register', [
                'title' => 'Register',
                'error' => 'Cet e-mail est déjà utilisé.'
            ]);
            return;
        }

        header('Location: /user/login');
        exit();
    }

    $this->renderView('user/register', ['title' => 'Register']);
}


public function login(): void {
    // session_destroy();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = ($_POST['email']);
        $motdepasse = ($_POST['motdepasse']);

        $userModel = new UserModel();
        $user = $userModel->logUser($email);

        if ($user && password_verify($motdepasse, $user['motdepasse'])) {
            $_SESSION['user'] = $user['id'];

            if ($_SESSION['user']==0) {
                header('Location: /reservation/list'); 
                exit(); 
            }else{
                header('Location: /reservation');
                exit();
            }
        }

        // If invalid login
        $this->renderView('user/login', [
            'title' => 'Login',
            'error' => 'Identifiants incorrects'
        ]);

    } else {
        $this->renderView('user/login', ['title' => 'Login']);
    }
}


    public function logout():void{
        session_destroy();
        header('Location: /user/login');
        exit();
    }
}

    // echo "UserController loaded";

