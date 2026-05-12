<?php

namespace App\Http\Controllers;

use App\Models\BenefitClaim;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class BenefitController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $latestClaim = BenefitClaim::where('user_id', $user->id)
            ->latest()
            ->first();

        $approvedClaim = BenefitClaim::where('user_id', $user->id)
            ->where('status', 'Disetujui')
            ->latest()
            ->first();

        $claim = $approvedClaim ?: $latestClaim;

        $isClaimed = false;
        $expiresAt = null;

        if ($claim && $claim->status === 'Disetujui') {
            $expiredDate = $this->getExpiredDate($claim);

            if ($expiredDate) {
                $isClaimed = $expiredDate->isFuture();
                $expiresAt = $expiredDate->translatedFormat('d M Y');
            }
        }

        $claimCode = null;

        if ($claim) {
            if (isset($claim->claim_code)) {
                $claimCode = $claim->claim_code;
            } elseif (isset($claim->claim_number)) {
                $claimCode = $claim->claim_number;
            }
        }

        $claimType = $claim->claim_type ?? 'BPJS Kesehatan';

        $benefits = [
            [
                'icon' => '🏥',
                'name' => 'BPJS Kesehatan',
                'price' => 'Rp 150k',
            ],
            [
                'icon' => '💼',
                'name' => 'BPJS Ketenagakerjaan',
                'price' => 'Rp 200k',
            ],
            [
                'icon' => '🏢',
                'name' => 'Jaminan Pensiun',
                'price' => 'Rp 100k',
            ],
        ];

        return view('benefits.index', compact(
            'latestClaim',
            'approvedClaim',
            'claim',
            'isClaimed',
            'claimCode',
            'claimType',
            'expiresAt',
            'benefits'
        ));
    }

    public function claim(Request $request)
    {
        $request->validate([
            'claim_type' => ['nullable', 'string', 'max:100'],
        ]);

        $user = $request->user();

        $activeClaim = BenefitClaim::where('user_id', $user->id)
            ->where('status', 'Disetujui')
            ->latest()
            ->get()
            ->first(function ($claim) {
                $expiredDate = $this->getExpiredDate($claim);

                return $expiredDate && $expiredDate->isFuture();
            });

        if ($activeClaim) {
            return redirect()
                ->route('benefits.index')
                ->with('success', 'Klaim Anda masih aktif.');
        }

        $claim = new BenefitClaim();

        $claim->user_id = $user->id;

        $claimNumber = 'CLM-' . now()->format('YmdHis') . '-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT);

        if (Schema::hasColumn('benefit_claims', 'claim_code')) {
            $claim->claim_code = $claimNumber;
        }

        if (Schema::hasColumn('benefit_claims', 'claim_number')) {
            $claim->claim_number = $claimNumber;
        }

        $claim->claim_type = $request->input('claim_type', 'BPJS Kesehatan');
        $claim->status = 'Disetujui';

        if (Schema::hasColumn('benefit_claims', 'description')) {
            $claim->description = 'Klaim perlindungan sosial dari akun WorkerPro.';
        }

        if (Schema::hasColumn('benefit_claims', 'claimed_at')) {
            $claim->claimed_at = now();
        }

        if (Schema::hasColumn('benefit_claims', 'approved_at')) {
            $claim->approved_at = now();
        }

        if (Schema::hasColumn('benefit_claims', 'expires_at')) {
            $claim->expires_at = now()->addYear();
        }

        $claim->save();

        return redirect()
            ->route('benefits.index')
            ->with('success', 'Klaim berhasil diajukan dan aktif selama 1 tahun.');
    }

    private function getExpiredDate($claim): ?Carbon
    {
        if (Schema::hasColumn('benefit_claims', 'expires_at') && !empty($claim->expires_at)) {
            return Carbon::parse($claim->expires_at);
        }

        if (Schema::hasColumn('benefit_claims', 'approved_at') && !empty($claim->approved_at)) {
            return Carbon::parse($claim->approved_at)->addYear();
        }

        if (Schema::hasColumn('benefit_claims', 'claimed_at') && !empty($claim->claimed_at)) {
            return Carbon::parse($claim->claimed_at)->addYear();
        }

        if (!empty($claim->created_at)) {
            return Carbon::parse($claim->created_at)->addYear();
        }

        return null;
    }
}