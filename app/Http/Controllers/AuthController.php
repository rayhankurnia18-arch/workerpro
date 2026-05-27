<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => [
                'required',
                'string',
                'max:120',
                'email',
                'regex:/^[A-Za-z0-9._%+\-]+@gmail\.com$/i',
            ],
            'password' => ['required', 'string', 'max:120'],
        ], [
            'login.email' => 'Login harus menggunakan email Gmail yang valid.',
            'login.regex' => 'Login harus menggunakan akun Gmail, contoh: nama@gmail.com.',
        ]);

        $email = strtolower(trim($data['login']));

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()
                ->withErrors([
                    'login' => 'Email atau password salah.',
                ])
                ->withInput();
        }

        if (!$user->email_verified_at) {
            return back()
                ->withErrors([
                    'login' => 'Akun belum diverifikasi. Silakan cek email verifikasi yang dikirim saat membuat akun.',
                ])
                ->withInput();
        }

        Auth::login($user, false);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'contact' => [
                'required',
                'string',
                'max:120',
                'email',
                'regex:/^[A-Za-z0-9._%+\-]+@gmail\.com$/i',
                'unique:users,email',
            ],

            'password' => ['required', 'string', 'min:4', 'confirmed'],
        ], [
            'contact.required' => 'Email wajib diisi.',
            'contact.email' => 'Format email tidak valid.',
            'contact.regex' => 'Email harus menggunakan akun Gmail, contoh: nama@gmail.com.',
            'contact.unique' => 'Email Gmail ini sudah terdaftar. Silakan login.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower(trim($data['contact'])),
            'phone' => null,
            'password' => Hash::make($data['password']),
            'skills' => [],
        ]);

        $this->sendVerificationEmail($user);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Cek Gmail Anda untuk verifikasi akun sebelum login.');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->stateless()
            ->with([
                'prompt' => 'select_account',
            ])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->user();

            $email = strtolower(trim($googleUser->getEmail()));

            if (!str_ends_with($email, '@gmail.com')) {
                return redirect()
                    ->route('login')
                    ->withErrors([
                        'login' => 'Login Google harus menggunakan akun Gmail.',
                    ]);
            }

            $user = User::where('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?: 'User Google',
                    'email' => $email,
                    'phone' => null,
                    'password' => Hash::make(Str::random(32)),
                    'skills' => [],
                    'email_verified_at' => now(),
                ]);
            } else {
                $user->forceFill([
                    'name' => $user->name ?: ($googleUser->getName() ?: 'User Google'),
                    'email_verified_at' => $user->email_verified_at ?: now(),
                ])->save();
            }

            Auth::login($user, false);

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        } catch (\Throwable $e) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Login Google gagal: ' . $e->getMessage(),
                ]);
        }
    }

    public function verifyEmail(Request $request, int $id, string $hash)
    {
        $user = User::findOrFail($id);

        if (!hash_equals((string) $hash, sha1($user->email))) {
            abort(403, 'Link verifikasi tidak valid.');
        }

        if (!$user->email_verified_at) {
            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();
        }

        return redirect()
            ->route('login')
            ->with('success', 'Email berhasil diverifikasi. Silakan login.');
    }

    public function resendVerificationLink(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
                'regex:/^[A-Za-z0-9._%+\-]+@gmail\.com$/i',
            ],
        ], [
            'email.regex' => 'Email harus menggunakan akun Gmail.',
        ]);

        $email = strtolower(trim($request->email));

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()
                ->withErrors([
                    'email' => 'Email Gmail belum terdaftar di WorkerPro.',
                ])
                ->withInput();
        }

        if ($user->email_verified_at) {
            return redirect()
                ->route('login')
                ->with('success', 'Email sudah terverifikasi. Silakan login.');
        }

        $this->sendVerificationEmail($user);

        return redirect()
            ->route('login')
            ->with('success', 'Link verifikasi baru sudah dikirim ke Gmail Anda.');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'contact' => [
                'required',
                'string',
                'max:120',
                'email',
                'regex:/^[A-Za-z0-9._%+\-]+@gmail\.com$/i',
            ],
        ], [
            'contact.required' => 'Email wajib diisi.',
            'contact.email' => 'Format email tidak valid.',
            'contact.regex' => 'Email harus menggunakan akun Gmail.',
        ]);

        $email = strtolower(trim($request->contact));

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()
                ->withErrors([
                    'contact' => 'Email Gmail belum terdaftar di WorkerPro.',
                ])
                ->withInput();
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetLink = route('password.reset', [
            'token' => $token,
            'email' => $email,
        ]);

        Mail::raw(
            "Halo {$user->name},\n\n" .
            "Kami menerima permintaan reset password akun WorkerPro Anda.\n\n" .
            "Klik link berikut untuk membuat password baru:\n\n" .
            $resetLink . "\n\n" .
            "Link ini berlaku selama 60 menit.\n\n" .
            "Jika Anda tidak meminta reset password, abaikan email ini.\n\n" .
            "Salam,\nWorkerPro",
            function ($message) use ($email) {
                $message->to($email)
                    ->subject('Reset Password WorkerPro');
            }
        );

        return redirect()
            ->route('login')
            ->with('success', 'Link reset password sudah dikirim ke email Gmail Anda.');
    }

    public function showResetPassword(Request $request, string $token)
    {
        $email = strtolower(trim($request->query('email')));

        if (!$email) {
            return redirect()
                ->route('forgot')
                ->withErrors([
                    'contact' => 'Email reset password tidak valid.',
                ]);
        }

        $resetData = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$resetData) {
            return redirect()
                ->route('forgot')
                ->withErrors([
                    'contact' => 'Token reset password tidak ditemukan. Silakan minta link baru.',
                ]);
        }

        $tokenExpired = Carbon::parse($resetData->created_at)
            ->addMinutes(60)
            ->isPast();

        if ($tokenExpired) {
            DB::table('password_reset_tokens')
                ->where('email', $email)
                ->delete();

            return redirect()
                ->route('forgot')
                ->withErrors([
                    'contact' => 'Link reset password sudah kedaluwarsa. Silakan minta link baru.',
                ]);
        }

        if (!Hash::check($token, $resetData->token)) {
            return redirect()
                ->route('forgot')
                ->withErrors([
                    'contact' => 'Token reset password tidak valid.',
                ]);
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
        ], [
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $email = strtolower(trim($data['email']));

        $resetData = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$resetData) {
            return redirect()
                ->route('forgot')
                ->withErrors([
                    'contact' => 'Token reset password tidak ditemukan. Silakan minta link baru.',
                ]);
        }

        $tokenExpired = Carbon::parse($resetData->created_at)
            ->addMinutes(60)
            ->isPast();

        if ($tokenExpired) {
            DB::table('password_reset_tokens')
                ->where('email', $email)
                ->delete();

            return redirect()
                ->route('forgot')
                ->withErrors([
                    'contact' => 'Link reset password sudah kedaluwarsa. Silakan minta link baru.',
                ]);
        }

        if (!Hash::check($data['token'], $resetData->token)) {
            return redirect()
                ->route('forgot')
                ->withErrors([
                    'contact' => 'Token reset password tidak valid.',
                ]);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()
                ->route('forgot')
                ->withErrors([
                    'contact' => 'Akun tidak ditemukan.',
                ]);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->delete();

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function sendVerificationEmail(User $user): void
    {
        $verificationLink = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => sha1($user->email),
            ]
        );

        Mail::raw(
            "Halo {$user->name},\n\n" .
            "Terima kasih sudah mendaftar di WorkerPro.\n\n" .
            "Klik link berikut untuk verifikasi akun Anda:\n\n" .
            $verificationLink . "\n\n" .
            "Link ini berlaku selama 60 menit.\n\n" .
            "Setelah email berhasil diverifikasi, Anda bisa login ke WorkerPro.\n\n" .
            "Salam,\nWorkerPro",
            function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Verifikasi Akun WorkerPro');
            }
        );
    }
}