<?php

namespace App\Http\Controllers;

use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        $completedLessons = LessonProgress::where('user_id', $user->id)
            ->where('is_completed', true)
            ->count();

        $certificates = QuizAttempt::where('user_id', $user->id)
            ->where('passed', true)
            ->count();

        $latestAttempts = QuizAttempt::where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        return view('profile.show', compact(
            'user',
            'completedLessons',
            'certificates',
            'latestAttempts'
        ));
    }

    public function edit()
    {
        return view('profile.edit', [
            'user' => auth()->user()
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:180'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $data['photo'] = $request->file('photo')->store('profile-photos', 'public');
        }

        $user->update($data);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function addSkill(Request $request)
    {
        $request->validate([
            'skill' => ['required', 'string', 'max:40']
        ]);

        $user = auth()->user();

        $skills = $user->skills ?: [];
        $skills[] = $request->skill;

        $user->update([
            'skills' => array_values(array_unique($skills))
        ]);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Skill berhasil ditambahkan.');
    }
}