<?php

declare(strict_types=1);

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\InternshipController;
use App\Controllers\CandidateController;

/** @var Router $router */

$router->get('/', [HomeController::class, 'index']);
$router->get('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'register']);
$router->get('/internships', [InternshipController::class, 'index']);
$router->get('/internship/{slug}', [InternshipController::class, 'show']);
$router->get('/apply/{slug}', [InternshipController::class, 'apply']);
$router->post('/apply/{slug}', [CandidateController::class, 'submitApplication']);

