<?php

namespace App\Http\Controllers;

use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function assessment()
    {
        $questions = [
            [
                'name' => 'digital_level',
                'question' => 'Seberapa familiar Anda dengan teknologi digital?',
                'options' => ['Pemula', 'Menengah', 'Mahir', 'Ahli'],
            ],
            [
                'name' => 'goal',
                'question' => 'Apa tujuan utama Anda mengikuti pelatihan?',
                'options' => ['Tingkatkan skill', 'Cari kerja', 'Sertifikasi'],
            ],
            [
                'name' => 'time',
                'question' => 'Berapa waktu belajar yang Anda punya per hari?',
                'options' => ['15 menit', '30 menit', '1 jam atau lebih'],
            ],
            [
                'name' => 'computer_usage',
                'question' => 'Seberapa sering Anda menggunakan komputer atau laptop?',
                'options' => ['Jarang', 'Kadang-kadang', 'Sering', 'Setiap hari'],
            ],
            [
                'name' => 'internet_confidence',
                'question' => 'Seberapa nyaman Anda menggunakan internet untuk mencari informasi?',
                'options' => ['Belum nyaman', 'Cukup nyaman', 'Nyaman', 'Sangat nyaman'],
            ],
            [
                'name' => 'work_interest',
                'question' => 'Bidang pekerjaan apa yang paling Anda minati?',
                'options' => ['Administrasi', 'Customer Service', 'Data Entry', 'Digital Marketing', 'Desain'],
            ],
            [
                'name' => 'learning_style',
                'question' => 'Metode belajar seperti apa yang paling cocok untuk Anda?',
                'options' => ['Video singkat', 'Materi bacaan', 'Latihan praktik', 'Kuis interaktif'],
            ],
            [
                'name' => 'software_experience',
                'question' => 'Aplikasi apa yang pernah Anda gunakan sebelumnya?',
                'options' => ['Microsoft Word', 'Microsoft Excel', 'Google Docs', 'Canva', 'Belum pernah'],
            ],
            [
                'name' => 'confidence_level',
                'question' => 'Seberapa percaya diri Anda menggunakan teknologi untuk bekerja?',
                'options' => ['Belum percaya diri', 'Cukup percaya diri', 'Percaya diri', 'Sangat percaya diri'],
            ],
            [
                'name' => 'target_after_training',
                'question' => 'Apa target Anda setelah menyelesaikan pelatihan ini?',
                'options' => ['Mendapat pekerjaan', 'Meningkatkan kemampuan', 'Mendapat sertifikat', 'Membuka peluang karir baru'],
            ],
        ];

        return view('courses.assessment', compact('questions'));
    }

    public function saveAssessment(Request $request)
    {
        $questionNames = [
            'digital_level',
            'goal',
            'time',
            'computer_usage',
            'internet_confidence',
            'work_interest',
            'learning_style',
            'software_experience',
            'confidence_level',
            'target_after_training',
        ];

        $rules = [];

        foreach ($questionNames as $name) {
            $rules[$name] = ['required', 'string'];
        }

        $answers = $request->validate($rules);

        session([
            'assessment' => $answers,
            'assessment_completed_' . auth()->id() => true,
        ]);

        return redirect()
            ->route('courses.modules')
            ->with('success', 'Rekomendasi modul berhasil dibuat.');
    }

    public function modules()
    {
        $modules = config('workerpro.modules');

        $completedCount = LessonProgress::where('user_id', auth()->id())
            ->where('is_completed', true)
            ->count();

        $totalLessons = collect($modules)->sum(fn ($m) => count($m['lessons']));

        return view('courses.modules', compact('modules', 'completedCount', 'totalLessons'));
    }

    public function lesson(string $moduleSlug, int $lessonNumber)
    {
        [$module, $lesson, $index] = $this->findLesson($moduleSlug, $lessonNumber);

        $this->guardLessonAccess($moduleSlug, $lessonNumber);

        $modules = config('workerpro.modules');

        $completed = LessonProgress::where('user_id', auth()->id())
            ->where('module_slug', $moduleSlug)
            ->where('is_completed', true)
            ->pluck('lesson_number')
            ->toArray();

        return view('courses.lesson', compact(
            'module',
            'lesson',
            'index',
            'completed',
            'modules',
            'moduleSlug',
            'lessonNumber'
        ));
    }

    public function completeLesson(Request $request, string $moduleSlug, int $lessonNumber)
    {
        [$module, $lesson, $index] = $this->findLesson($moduleSlug, $lessonNumber);

        $this->guardLessonAccess($moduleSlug, $lessonNumber);

        $request->validate([
            'moodle_confirm' => ['accepted'],
        ], [
            'moodle_confirm.accepted' => 'Centang konfirmasi selesai belajar terlebih dahulu.',
        ]);

        LessonProgress::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'module_slug' => $moduleSlug,
                'lesson_number' => $lessonNumber,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        $next = $lessonNumber + 1;

        if (isset($module['lessons'][$next - 1])) {
            return redirect()
                ->route('courses.lesson', [$moduleSlug, $next])
                ->with('success', 'Pelajaran selesai. Lanjut ke materi berikutnya.');
        }

        return redirect()
            ->route('courses.quiz')
            ->with('success', 'Semua pelajaran modul selesai. Silakan kerjakan kuis.');
    }

    public function quiz()
    {
        $this->guardQuizAccess();

        $questions = config('workerpro.quiz');

        return view('courses.quiz', compact('questions'));
    }

    public function submitQuiz(Request $request)
    {
        $this->guardQuizAccess();

        $questions = config('workerpro.quiz');

        $rules = [];

        foreach ($questions as $i => $question) {
            $rules['answer_' . $i] = ['required'];
        }

        $request->validate($rules, [
            'required' => 'Semua pertanyaan harus dijawab terlebih dahulu.',
        ]);

        $answers = [];
        $score = 0;
        $details = [];

        foreach ($questions as $i => $question) {
            $userAnswer = (int) $request->input('answer_' . $i);
            $correctAnswer = (int) $question['answer'];

            $isCorrect = $userAnswer === $correctAnswer;

            if ($isCorrect) {
                $score++;
            }

            $answers[$i] = $userAnswer;

            $details[] = [
                'number' => $i + 1,
                'question' => $question['question'],
                'options' => $question['options'],
                'user_answer_index' => $userAnswer,
                'user_answer_text' => $question['options'][$userAnswer] ?? '-',
                'correct_answer_index' => $correctAnswer,
                'correct_answer_text' => $question['options'][$correctAnswer] ?? '-',
                'is_correct' => $isCorrect,
            ];
        }

        $totalQuestions = count($questions);
        $finalScore = $totalQuestions > 0 ? round(($score / $totalQuestions) * 100) : 0;
        $passed = $finalScore >= 70;

        $attempt = QuizAttempt::create([
            'user_id' => auth()->id(),
            'score' => $score,
            'total_questions' => $totalQuestions,
            'answers' => $answers,
            'passed' => $passed,
        ]);

        session([
            'quiz_result_' . $attempt->id => [
                'final_score' => $finalScore,
                'score' => $score,
                'total_questions' => $totalQuestions,
                'passed' => $passed,
                'details' => $details,
            ],
        ]);

        return redirect()
            ->route('courses.quiz.result', $attempt->id)
            ->with('success', 'Kuis selesai. Lihat hasil kuis Anda.');
    }

    public function quizResult(QuizAttempt $attempt)
    {
        abort_if((int) $attempt->user_id !== (int) auth()->id(), 403);

        $result = session('quiz_result_' . $attempt->id);

        if (!$result) {
            $questions = config('workerpro.quiz');
            $answers = $attempt->answers ?: [];
            $details = [];

            foreach ($questions as $i => $question) {
                $userAnswer = $answers[$i] ?? null;
                $correctAnswer = (int) $question['answer'];

                $details[] = [
                    'number' => $i + 1,
                    'question' => $question['question'],
                    'options' => $question['options'],
                    'user_answer_index' => $userAnswer,
                    'user_answer_text' => $userAnswer !== null ? ($question['options'][$userAnswer] ?? '-') : '-',
                    'correct_answer_index' => $correctAnswer,
                    'correct_answer_text' => $question['options'][$correctAnswer] ?? '-',
                    'is_correct' => $userAnswer !== null && (int) $userAnswer === $correctAnswer,
                ];
            }

            $finalScore = $attempt->total_questions > 0
                ? round(($attempt->score / $attempt->total_questions) * 100)
                : 0;

            $result = [
                'final_score' => $finalScore,
                'score' => $attempt->score,
                'total_questions' => $attempt->total_questions,
                'passed' => $finalScore >= 70,
                'details' => $details,
            ];
        }

        return view('courses.quiz-result', compact('attempt', 'result'));
    }

    public function certificate()
    {
        $attempt = QuizAttempt::where('user_id', auth()->id())
            ->where('passed', true)
            ->latest()
            ->first();

        if (!$attempt) {
            return redirect()
                ->route('courses.quiz')
                ->with('error', 'Nilai minimal untuk mendapatkan sertifikat adalah 70/100. Silakan ulangi kuis.');
        }

        return view('courses.certificate', compact('attempt'));
    }

    private function findLesson(string $moduleSlug, int $lessonNumber): array
    {
        $module = collect(config('workerpro.modules'))
            ->firstWhere('slug', $moduleSlug);

        abort_if(! $module, 404);

        $index = $lessonNumber - 1;

        abort_if(! isset($module['lessons'][$index]), 404);

        return [$module, $module['lessons'][$index], $index];
    }

    private function guardLessonAccess(string $moduleSlug, int $lessonNumber): void
    {
        if ($lessonNumber <= 1) {
            return;
        }

        $previousLessonCompleted = LessonProgress::where('user_id', auth()->id())
            ->where('module_slug', $moduleSlug)
            ->where('lesson_number', $lessonNumber - 1)
            ->where('is_completed', true)
            ->exists();

        if (!$previousLessonCompleted) {
            redirect()
                ->route('courses.lesson', [$moduleSlug, $lessonNumber - 1])
                ->with('error', 'Selesaikan pelajaran sebelumnya terlebih dahulu.')
                ->send();

            exit;
        }
    }

    private function guardQuizAccess(): void
    {
        $modules = config('workerpro.modules');

        foreach ($modules as $module) {
            $moduleSlug = $module['slug'];

            foreach ($module['lessons'] as $index => $lesson) {
                $lessonNumber = $index + 1;

                $completed = LessonProgress::where('user_id', auth()->id())
                    ->where('module_slug', $moduleSlug)
                    ->where('lesson_number', $lessonNumber)
                    ->where('is_completed', true)
                    ->exists();

                if (!$completed) {
                    redirect()
                        ->route('courses.lesson', [$moduleSlug, $lessonNumber])
                        ->with('error', 'Selesaikan semua pelajaran sebelum mengerjakan kuis.')
                        ->send();

                    exit;
                }
            }
        }
    }
}