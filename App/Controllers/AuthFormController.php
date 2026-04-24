<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Controllers\AuthController;
use App\Models\User;

class AuthFormController extends AuthController
{
    public function login(): void {}

    public function login_post(): void
    {
        $user = User::findByMailAddressAndPassword($_POST['user']['mailAddress'], $_POST['user']['password']);

        if ($user === null) {
            $this->flash->danger('Identifiants invalides');
            $this->redirect('./login');
        }

        $_SESSION['user'] = $user;
        $this->flash->success('Connexion réussie');
        $this->redirect('/auth');
    }

    public function logout(): void
    {
        session_destroy();
        session_start();

        $this->redirect("/auth");
    }
}
