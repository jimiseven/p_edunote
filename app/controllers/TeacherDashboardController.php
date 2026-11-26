<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Announcement;
use App\Models\CourseAdvisor;
use App\Models\TeacherDashboard;

class TeacherDashboardController extends Controller
{
    public function index(): void
    {
        require_role('Docente');

        $userId = (int) $_SESSION['user_id'];

        $this->view('teacher/dashboard', [
            'title' => 'Mis Cursos',
            'courses' => TeacherDashboard::assignedCourses($userId),
            'announcements' => Announcement::activeForTeacher($userId),
            'advisory' => CourseAdvisor::findActiveAdvisoryForUser($userId),
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }
}
