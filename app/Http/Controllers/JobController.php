<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $skills = session('job_skills_' . $userId, []);
        $suggestions = ['Microsoft Office', 'Komunikasi', 'Analisis Data', 'Teamwork'];

        $searched = $request->boolean('search') || count($skills) > 0;

        $jobs = collect();

        if ($searched) {
            $query = Job::query()->where('is_active', true);

            if (count($skills) > 0) {
                $query->where(function ($q) use ($skills) {
                    foreach ($skills as $skill) {
                        $q->orWhere('title', 'like', "%{$skill}%")
                            ->orWhere('company', 'like', "%{$skill}%")
                            ->orWhere('description', 'like', "%{$skill}%")
                            ->orWhereJsonContains('tags', $skill);
                    }
                });
            }

            $jobs = $query
                ->latest()
                ->limit(30)
                ->get()
                ->map(fn ($job) => [
                    'id' => $job->id,
                    'title' => $job->title,
                    'company' => $job->company,
                    'location' => $job->location,
                    'salary' => $job->salary,
                    'tags' => $job->tags ?: [],
                ]);
        }

        return view('jobs.index', compact(
            'skills',
            'suggestions',
            'jobs',
            'searched'
        ));
    }

    public function addSkill(Request $request)
    {
        $request->validate([
            'skill' => ['required', 'string', 'max:40'],
        ]);

        $userId = auth()->id();
        $key = 'job_skills_' . $userId;

        $skills = session($key, []);
        $skills[] = trim($request->skill);

        session([
            $key => array_values(array_unique(array_filter($skills))),
        ]);

        return redirect()
            ->route('jobs.index')
            ->with('success', 'Skill berhasil ditambahkan.');
    }

    public function applyForm(Request $request)
    {
        $job = [
            'title' => $request->query('job_title'),
            'company' => $request->query('company'),
            'location' => $request->query('location'),
            'salary' => $request->query('salary'),
        ];

        if (!$job['title'] || !$job['company']) {
            return redirect()
                ->route('jobs.index', ['search' => 1])
                ->with('error', 'Pilih lowongan terlebih dahulu.');
        }

        return view('jobs.apply', compact('job'));
    }

    public function apply(Request $request)
    {
        $data = $request->validate([
            'job_title' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'salary' => ['nullable', 'string', 'max:150'],

            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],

            'cv_file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'certificate_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
            'cv_file.required' => 'CV wajib diunggah.',
            'cv_file.mimes' => 'CV harus berupa PDF, DOC, atau DOCX.',
            'certificate_file.mimes' => 'Sertifikat harus berupa PDF atau gambar.',
        ]);

        $cvPath = $request->file('cv_file')->store('applications/cv', 'public');

        $certificatePath = null;

        if ($request->hasFile('certificate_file')) {
            $certificatePath = $request->file('certificate_file')->store('applications/certificates', 'public');
        }

        $application = new Application();

        $application->user_id = auth()->id();

        $application->full_name = $data['full_name'];
        $application->phone = preg_replace('/\D+/', '', $data['phone']);
        $application->address = $data['address'];

        $application->job_title = $data['job_title'];
        $application->company = $data['company'];
        $application->location = $data['location'] ?? null;
        $application->salary = $data['salary'] ?? null;

        $application->cv_file = $cvPath;
        $application->certificate_file = $certificatePath;

        $application->status = 'Diproses';
        $application->applied_at = now();

        $application->save();

        return redirect()
            ->route('jobs.applications')
            ->with('success', 'Lamaran berhasil dikirim dan sedang diproses.');
    }

    public function applications()
    {
        $applications = Application::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('jobs.applications', compact('applications'));
    }
}