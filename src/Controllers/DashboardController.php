<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Support\Auth;
use App\Support\View;

final class DashboardController {
    public function index(): void {
        Auth::requireLogin();

        $projects       = Project::all();
        $myTasks        = Task::all(['assigned_to' => Auth::id()]);
        $allTasks       = Task::all();
        $stats          = Task::stats();
        $recentComments = Comment::recent(6);
        $teamCount      = count(User::all());

        View::render('dashboard/index', [
            'pageTitle'      => 'Dashboard — TaskFlow',
            'projects'       => $projects,
            'myTasks'        => $myTasks,
            'allTasks'       => $allTasks,
            'stats'          => $stats,
            'recentComments' => $recentComments,
            'teamCount'      => $teamCount,
            'projectCount'   => count($projects),
        ]);
    }
}
