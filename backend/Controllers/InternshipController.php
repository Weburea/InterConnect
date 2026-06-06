<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class InternshipController extends Controller
{
    public function index(): void
    {
        $this->renderView('landing/internships', [
            'title' => 'Browse Internships - InternConnect'
        ]);
    }
}
