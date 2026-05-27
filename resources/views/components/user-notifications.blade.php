@auth
    @php
        $applications = \App\Models\Application::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        $claims = \App\Models\BenefitClaim::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        $notifications = collect();

        foreach ($applications as $application) {
            $status = $application->status ?? 'Diproses';

            $notifications->push([
                'type' => 'Lamaran Kerja',
                'title' => $application->job_title ?? 'Lamaran Pekerjaan',
                'status' => $status,
                'message' => match($status) {
                    'Diterima' => 'Selamat, lamaran kerja Anda diterima oleh admin.',
                    'Ditolak' => 'Maaf, lamaran kerja Anda ditolak oleh admin.',
                    default => 'Lamaran kerja Anda sedang diproses oleh admin.',
                },
                'time' => $application->updated_at,
                'icon' => match($status) {
                    'Diterima' => 'check-circle',
                    'Ditolak' => 'x-circle',
                    default => 'clock',
                },
                'colorClass' => match($status) {
                    'Diterima' => 'notif-accepted',
                    'Ditolak' => 'notif-rejected',
                    default => 'notif-processing',
                },
            ]);
        }

        foreach ($claims as $claim) {
            $status = $claim->status ?? 'Diproses';

            $notifications->push([
                'type' => 'Ajuan BPJS',
                'title' => $claim->claim_type ?? $claim->benefit_name ?? 'BPJS Kesehatan',
                'status' => $status,
                'message' => match($status) {
                    'Diterima' => 'Selamat, ajuan BPJS kamu diterima oleh admin.',
                    'Ditolak' => 'Maaf, ajuan BPJS kamu ditolak oleh admin.',
                    default => 'Ajuan BPJS kamu sedang diproses oleh admin.',
                },
                'time' => $claim->updated_at,
                'icon' => match($status) {
                    'Diterima' => 'check-circle',
                    'Ditolak' => 'x-circle',
                    default => 'clock',
                },
                'colorClass' => match($status) {
                    'Diterima' => 'notif-accepted',
                    'Ditolak' => 'notif-rejected',
                    default => 'notif-processing',
                },
            ]);
        }

        $notifications = $notifications
            ->sortByDesc('time')
            ->take(6)
            ->values();
    @endphp

    <details class="notif-wrap">
        <summary class="bell notif-bell">
            <i data-lucide="bell"></i>

            @if($notifications->count())
                <span class="notif-dot"></span>
            @endif
        </summary>

        <div class="notif-popup">
            <div class="notif-popup-head">
                <h3>Notifikasi</h3>
                <span>{{ $notifications->count() }} baru</span>
            </div>

            @forelse($notifications as $notif)
                <div class="notif-item">
                    <div class="notif-icon {{ $notif['colorClass'] }}">
                        <i data-lucide="{{ $notif['icon'] }}"></i>
                    </div>

                    <div>
                        <b>{{ $notif['type'] }} - {{ $notif['status'] }}</b>
                        <p>{{ $notif['message'] }}</p>
                        <p style="margin-top:4px">
                            {{ $notif['title'] }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="notif-item">
                    <div class="notif-icon notif-processing">
                        <i data-lucide="bell"></i>
                    </div>

                    <div>
                        <b>Belum ada notifikasi</b>
                        <p>Status lamaran dan BPJS akan muncul di sini.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </details>
@endauth