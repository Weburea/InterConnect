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

    public function loginPost(): void
    {
        $email = $_POST['email'] ?? '';
        $name = 'Sarah';
        if (!empty($email)) {
            $parts = explode('@', $email);
            $name = ucfirst($parts[0]);
        }
        header('Location: ' . url('/welcome-pro?name=' . urlencode($name)));
        exit;
    }

    public function register(): void
    {
        $this->renderView('auth/register', [
            'title' => 'Register - InternConnect'
        ], 'auth');
    }

    public function registerPost(): void
    {
        $name = $_POST['name'] ?? 'Sarah';
        header('Location: ' . url('/welcome?name=' . urlencode($name)));
        exit;
    }

    public function welcome(): void
    {
        $name = $_GET['name'] ?? 'Sarah';
        $this->renderView('auth/welcome', [
            'title' => 'Welcome - InterConnect',
            'name' => $name
        ], 'auth');
    }

    public function welcomePro(): void
    {
        $name = $_GET['name'] ?? 'Sarah';
        $this->renderView('auth/welcome_pro', [
            'title' => 'Welcome to Pro - InterConnect',
            'name' => $name
        ], 'auth');
    }
}
