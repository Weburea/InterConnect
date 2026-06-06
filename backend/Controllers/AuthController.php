<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller
{
    public function login(): void
    {
        $this->renderView('auth/login', [
            'title' => 'Login - InternConnect'
        ], 'auth');
    }

    public function register(): void
    {
        $this->renderView('auth/register', [
            'title' => 'Register - InternConnect'
        ], 'auth');
    }
}
