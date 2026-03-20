<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class AuthFormController extends \App\Controllers\AppController
{
    public function login(): void {}

    public function login_post(): void
    {
        $user = User::findByMailAddressAndPassword($_POST['user']['mailAddress'], $_POST['user']['password']);

        if ($user == null) {
            $this->flash->danger('Le nom d\'utilisateur est invalide');
            $this->redirect('/auth');
        }

        $_SESSION['user'] = $user;
        $this->flash->success('Le processus de connexion a réussi');
        $this->redirect('/auth');
    }

    public function logout(): void
    {
        session_destroy();
        session_start();

        $this->redirect("/auth");
    }
}
