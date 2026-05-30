<?php

namespace App\Http\Controllers;

use App\Models\BenefitClaim;
use App\Models\JaminanClaim;
use App\Models\JaminanPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class JaminanPaymentController extends Controller
{
    private function setupMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = filter_var(config('services.midtrans.is_production'), FILTER_VALIDATE_BOOLEAN);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function create()
    {
        $this->setupMidtrans();

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | BenefitClaim = data utama yang tampil di halaman /jaminan
        |--------------------------------------------------------------------------
        */
        $benefitClaim = BenefitClaim::where('user_id', $user->id)
            ->latest()
            ->first();

        if (!$benefitClaim) {
            return redirect()->route('benefits.index')
                ->with('error', 'Silakan klaim jaminan terlebih dahulu.');
        }

        /*
        |--------------------------------------------------------------------------
        | Kalau BenefitClaim masih aktif, jangan bayar ulang
        |--------------------------------------------------------------------------
        */
        $isBenefitStillActive =
            $benefitClaim->status === 'Diterima'
            && $benefitClaim->payment_status === 'Lunas'
            && $benefitClaim->expires_at
            && now()->lessThanOrEqualTo($benefitClaim->expires_at);

        if ($isBenefitStillActive) {
            return redirect()->route('benefits.index')
                ->with('success', 'Jaminan Anda masih aktif.');
        }

        /*
        |--------------------------------------------------------------------------
        | JaminanClaim tetap dipakai untuk relasi JaminanPayment
        |--------------------------------------------------------------------------
        */
        $claim = JaminanClaim::firstOrCreate(
            ['user_id' => $user->id],
            [
                'type' => 'bpjs_kesehatan',
                'status' => 'pending_payment',
                'claimed_at' => now(),
                'free_until' => now()->subMinute(),
                'paid_until' => null,
                'payment_status' => 'unpaid',
            ]
        );

        $amount = 68800;
        $orderId = 'JMN-' . $claim->id . '-' . time();

        $payment = JaminanPayment::create([
            'user_id' => $user->id,
            'jaminan_claim_id' => $claim->id,
            'order_id' => $orderId,
            'amount' => $amount,
            'status' => 'pending',
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
            ],
            'item_details' => [
                [
                    'id' => 'jaminan-workerpro',
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => 'Iuran Jaminan Sosial WorkerPro 1 Bulan',
                ],
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('benefits.midtrans-snap', [
            'snapToken' => $snapToken,
            'clientKey' => config('services.midtrans.client_key'),
            'claim' => $claim,
            'benefitClaim' => $benefitClaim,
            'payment' => $payment,
            'amount' => $amount,
        ]);
    }

    public function notification(Request $request)
    {
        $this->setupMidtrans();

        $notification = new Notification();

        $orderId = $notification->order_id;
        $transactionStatus = $notification->transaction_status;
        $fraudStatus = $notification->fraud_status ?? null;

        $payment = JaminanPayment::where('order_id', $orderId)->first();

        if (!$payment) {
            return response()->json([
                'message' => 'Payment not found',
            ], 404);
        }

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $this->markAsPaid($payment, $notification);
            }
        }

        if ($transactionStatus === 'settlement') {
            $this->markAsPaid($payment, $notification);
        }

        if (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $payment->update([
                'status' => $transactionStatus,
                'payment_type' => $notification->payment_type ?? null,
                'transaction_id' => $notification->transaction_id ?? null,
            ]);

            if ($payment->claim) {
                $payment->claim->update([
                    'payment_status' => 'unpaid',
                    'status' => 'pending_payment',
                ]);
            }

            $benefitClaim = BenefitClaim::where('user_id', $payment->user_id)
                ->latest()
                ->first();

            if ($benefitClaim) {
                $benefitClaim->update([
                    'payment_status' => 'Belum Lunas',
                ]);
            }
        }

        return response()->json([
            'message' => 'OK',
        ]);
    }

    private function markAsPaid(JaminanPayment $payment, $notification): void
    {
        if ($payment->status === 'paid') {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Update JaminanClaim
        |--------------------------------------------------------------------------
        */
        $claim = $payment->claim;

        if ($claim) {
            $startDate = $claim->paid_until && now()->lessThan($claim->paid_until)
                ? Carbon::parse($claim->paid_until)
                : now();

            $claim->update([
                'paid_until' => $startDate->copy()->addMonthNoOverflow(),
                'payment_status' => 'paid',
                'status' => 'active',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Update BenefitClaim yang tampil di halaman /jaminan
        |--------------------------------------------------------------------------
        */
        $benefitClaim = BenefitClaim::where('user_id', $payment->user_id)
            ->latest()
            ->first();

        if ($benefitClaim) {
            $baseDate = $benefitClaim->expires_at && now()->lessThan($benefitClaim->expires_at)
                ? $benefitClaim->expires_at
                : now();

            $benefitClaim->update([
                'status' => 'Diterima',
                'payment_status' => 'Lunas',
                'paid_at' => now(),
                'approved_at' => $benefitClaim->approved_at ?? now(),
                'expires_at' => $baseDate->copy()->addMonthNoOverflow(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Update data payment
        |--------------------------------------------------------------------------
        */
        $payment->update([
            'status' => 'paid',
            'payment_type' => $notification->payment_type ?? null,
            'transaction_id' => $notification->transaction_id ?? null,
            'paid_at' => now(),
        ]);
    }
}