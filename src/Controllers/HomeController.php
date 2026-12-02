<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Support\Auth;
use App\Support\View;

final class HomeController {
    public function index(): void {
        View::render('home/index', [
            'pageTitle' => 'TaskFlow — Task & Project Collaboration System',
            'isGuest'   => !Auth::check(),
        ]);
    }
}
