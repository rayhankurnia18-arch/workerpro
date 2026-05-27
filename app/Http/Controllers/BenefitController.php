<?php

namespace App\Http\Controllers;

use App\Models\BenefitClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BenefitController extends Controller
{
    public function index()
    {
        $claim = BenefitClaim::where('user_id', auth()->id())
            ->latest()
            ->first();

        $benefits = [
            [
                'icon' => '⚕',
                'name' => 'BPJS Kesehatan',
                'price' => 'Rp 42.000',
            ],
            [
                'icon' => '🛡',
                'name' => 'BPJS Ketenagakerjaan',
                'price' => 'Rp 16.800',
            ],
            [
                'icon' => '☂',
                'name' => 'Jaminan Kecelakaan Kerja',
                'price' => 'Rp 10.000',
            ],
        ];

        return view('benefits.index', compact('claim', 'benefits'));
    }

    public function claim(Request $request)
    {
        $existingClaim = BenefitClaim::where('user_id', auth()->id())
            ->latest()
            ->first();

        if ($existingClaim && in_array($existingClaim->status, ['Diproses', 'Diterima'])) {
            return redirect()
                ->route('benefits.index')
                ->with('success', 'Ajuan Anda sudah masuk dan sedang/ telah diproses.');
        }

        BenefitClaim::create([
            'user_id' => auth()->id(),
            'claim_number' => 'BPJS-' . strtoupper(Str::random(8)),
            'claim_type' => $request->claim_type ?? 'BPJS Kesehatan',
            'description' => 'Ajuan perlindungan sosial dari pengguna.',
            'status' => 'Diproses',
            'approved_at' => null,
            'expires_at' => null,
            'paid_at' => null,
            'payment_status' => null,
        ]);

        return redirect()
            ->route('benefits.index')
            ->with('success', 'Ajuan BPJS berhasil dikirim. Status sedang diproses admin.');
    }

    public function paymentPage()
    {
        $claim = BenefitClaim::where('user_id', auth()->id())
            ->latest()
            ->firstOrFail();

        if ($claim->status !== 'Diterima') {
            return redirect()
                ->route('benefits.index')
                ->withErrors(['payment' => 'Pembayaran hanya tersedia untuk klaim yang sudah diterima admin.']);
        }

        return view('benefits.payment', compact('claim'));
    }

    public function pay(Request $request)
    {
        $claim = BenefitClaim::where('user_id', auth()->id())
            ->latest()
            ->firstOrFail();

        if ($claim->status !== 'Diterima') {
            return redirect()
                ->route('benefits.index')
                ->withErrors(['payment' => 'Ajuan belum diterima admin.']);
        }

        $claim->update([
            'paid_at' => now(),
            'payment_status' => 'Lunas',
            'approved_at' => now(),
            'expires_at' => now()->addYear(),
        ]);

        return redirect()
            ->route('benefits.index')
            ->with('success', 'Pembayaran berhasil. Perlindungan sosial diperbarui selama 1 tahun.');
    }
}