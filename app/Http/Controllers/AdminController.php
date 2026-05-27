<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\BenefitClaim;
use App\Models\Job;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        abort_if(!auth()->check() || !auth()->user()->is_admin, 403, 'Akses hanya untuk admin.');
    }

    public function dashboard()
    {
        $this->checkAdmin();

        $totalJobs = Job::count();

        $totalApplications = Application::count();
        $processedApplications = Application::where('status', 'Diproses')->count();
        $acceptedApplications = Application::where('status', 'Diterima')->count();
        $rejectedApplications = Application::where('status', 'Ditolak')->count();

        $totalClaims = BenefitClaim::count();
        $processedClaims = BenefitClaim::where('status', 'Diproses')->count();
        $acceptedClaims = BenefitClaim::where('status', 'Diterima')->count();
        $rejectedClaims = BenefitClaim::where('status', 'Ditolak')->count();

        return view('admin.dashboard', compact(
            'totalJobs',
            'totalApplications',
            'processedApplications',
            'acceptedApplications',
            'rejectedApplications',
            'totalClaims',
            'processedClaims',
            'acceptedClaims',
            'rejectedClaims'
        ));
    }

    public function jobs()
    {
        $this->checkAdmin();

        $jobs = Job::latest()->get();

        return view('admin.jobs.index', compact('jobs'));
    }

    public function createJob()
    {
        $this->checkAdmin();

        return view('admin.jobs.create');
    }

    public function storeJob(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:150'],
            'salary' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'tags' => ['nullable', 'string'],
        ]);

        Job::create([
            'title' => $data['title'],
            'company' => $data['company'],
            'location' => $data['location'],
            'salary' => $data['salary'],
            'description' => $data['description'] ?? 'Lowongan pekerjaan dari WorkerPro.',
            'tags' => collect(explode(',', $data['tags'] ?? ''))
                ->map(fn ($tag) => trim($tag))
                ->filter()
                ->values()
                ->toArray(),
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.jobs')
            ->with('success', 'Lowongan pekerjaan berhasil ditambahkan.');
    }

    public function applications()
    {
        $this->checkAdmin();

        $applications = Application::with('user')
            ->latest()
            ->get();

        return view('admin.applications.index', compact('applications'));
    }

    public function updateApplicationStatus(Request $request, Application $application)
    {
        $this->checkAdmin();

        $request->validate([
            'status' => ['required', 'in:Diproses,Diterima,Ditolak'],
        ]);

        $application->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status lamaran berhasil diperbarui.');
    }

    public function benefitClaims()
    {
        $this->checkAdmin();

        $claims = BenefitClaim::with('user')
            ->latest()
            ->get();

        return view('admin.benefit-claims.index', compact('claims'));
    }

    public function updateBenefitClaimStatus(Request $request, BenefitClaim $claim)
    {
        $this->checkAdmin();

        $request->validate([
            'status' => ['required', 'in:Diproses,Diterima,Ditolak'],
        ]);

        $data = [
            'status' => $request->status,
        ];

        if ($request->status === 'Diterima') {
            $data['approved_at'] = now();
            $data['expires_at'] = now()->addYear();
            $data['payment_status'] = 'Aktif';
        }

        if ($request->status === 'Ditolak') {
            $data['approved_at'] = null;
            $data['expires_at'] = null;
            $data['paid_at'] = null;
            $data['payment_status'] = null;
        }

        if ($request->status === 'Diproses') {
            $data['approved_at'] = null;
            $data['expires_at'] = null;
            $data['paid_at'] = null;
            $data['payment_status'] = null;
        }

        $claim->update($data);

        return back()->with('success', 'Status ajuan BPJS berhasil diperbarui.');
    }
}