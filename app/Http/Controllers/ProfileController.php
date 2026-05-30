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
            'skill' => ['required', 'string', 'max:40'],
            'mode' => ['nullable', 'string', 'in:add,remove'],
        ]);

        $user = auth()->user();

        $skill = trim($request->skill);
        $mode = $request->input('mode', 'add');

        $skills = collect($user->skills ?: [])
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->values();

        if ($mode === 'remove') {
            $skills = $skills
                ->reject(fn ($item) => mb_strtolower($item) === mb_strtolower($skill))
                ->values();

            $user->update([
                'skills' => $skills->all(),
            ]);

            return redirect()
                ->route('profile.show')
                ->with('success', 'Skill berhasil dihapus.');
        }

        $exists = $skills->contains(fn ($item) => mb_strtolower($item) === mb_strtolower($skill));

        if (!$exists) {
            $skills->push($skill);
        }

        $user->update([
            'skills' => $skills->values()->all(),
        ]);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Skill berhasil ditambahkan.');
    }
}