<?php

namespace App\Http\Controllers;

use App\Models\LessonProgress;
use App\Models\QuizAttempt;

class DashboardController extends Controller
{
    public function index()
    {
        $completedLessons = LessonProgress::where('user_id', auth()->id())->where('is_completed', true)->count();
        $latestQuiz = QuizAttempt::where('user_id', auth()->id())->latest()->first();
        return view('dashboard.index', compact('completedLessons', 'latestQuiz'));
    }
}
