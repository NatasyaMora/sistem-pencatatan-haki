<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Login Admin menggunakan database lokal.
     * Login mahasiswa dan dosen menggunakan Bridge API v2.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'username.required' => 'NIM/NIP/NIK atau email Admin wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = trim($validated['username']);
        $password = $validated['password'];
        $remember = $request->boolean('remember');

        /*
         * 1. LOGIN ADMIN LOKAL
         */
        $localAdmin = User::query()
            ->where('email', $identifier)
            ->where('role', 'admin')
            ->first();

        if ($localAdmin) {
            if (Auth::attempt([
                'email' => $localAdmin->email,
                'password' => $password,
            ], $remember)) {
                $request->session()->regenerate();

                return redirect('/admin/dashboard');
            }

            return back()->withErrors([
                'username' => 'Email Admin atau password yang dimasukkan salah.',
            ])->onlyInput('username');
        }

        /*
         * 2. PERSIAPAN BRIDGE API
         */
        $baseUrl = rtrim(
            (string) config('services.bridge.base_url'),
            '/'
        );

        $timeout = (int) config('services.bridge.timeout', 15);

        if ($baseUrl === '') {
            return back()->withErrors([
                'username' => 'Konfigurasi API kampus belum tersedia. Hubungi Admin HAKIKU.',
            ])->onlyInput('username');
        }

        /*
         * 3. LOGIN MAHASISWA / DOSEN
         *
         * POST /api/v2/portal/login
         * Request menggunakan JSON.
         */
        try {
            $loginResponse = Http::asJson()
                ->acceptJson()
                ->timeout($timeout)
                ->post($baseUrl . '/api/v2/portal/login', [
                    'username' => $identifier,
                    'password' => $password,
                ]);
        } catch (ConnectionException $exception) {
            return back()->withErrors([
                'username' => 'Tidak dapat menghubungi API kampus. Periksa koneksi internet.',
            ])->onlyInput('username');
        }

        $loginJson = $loginResponse->json();

        $loginData = is_array($loginJson)
            ? ($loginJson['data'] ?? null)
            : null;

        $token = is_array($loginData)
            ? ($loginData['token'] ?? null)
            : null;

        /*
         * Validasi respons login.
         */
        if (
            !$loginResponse->successful() ||
            !is_array($loginJson) ||
            ($loginJson['status'] ?? false) !== true ||
            !is_array($loginData) ||
            !is_string($token) ||
            trim($token) === ''
        ) {
            if (in_array($loginResponse->status(), [401, 404], true)) {
                $message = 'NIM/NIP atau password Portal Akademik salah, atau akun tidak ditemukan.';
            } elseif ($loginResponse->serverError()) {
                $message = 'Layanan API kampus sedang bermasalah. Silakan coba kembali nanti.';
            } else {
                $message = 'Login gagal. Periksa kembali data akun yang dimasukkan.';
            }

            return back()->withErrors([
                'username' => $message,
            ])->onlyInput('username');
        }

        /*
         * 4. VALIDASI ROLE
         */
        $apiRole = strtolower(trim(
            (string) ($loginData['role'] ?? '')
        ));

        if (!in_array($apiRole, ['mahasiswa', 'dosen'], true)) {
            $this->revokeBridgeToken($token);

            return back()->withErrors([
                'username' => 'Jenis akun tidak didukung oleh HAKIKU.',
            ])->onlyInput('username');
        }

        /*
         * 5. MENGAMBIL PROFIL PENGGUNA
         *
         * GET /api/v2/profil
         * Menggunakan Bearer Token.
         */
        try {
            $profileResponse = Http::withToken($token)
                ->acceptJson()
                ->timeout($timeout)
                ->get($baseUrl . '/api/v2/profil');
        } catch (ConnectionException $exception) {
            $this->revokeBridgeToken($token);

            return back()->withErrors([
                'username' => 'Login berhasil, tetapi profil kampus tidak dapat dihubungi. Silakan coba lagi.',
            ])->onlyInput('username');
        }

        $profileJson = $profileResponse->json();

        $profileData = is_array($profileJson)
            ? ($profileJson['data'] ?? null)
            : null;

        if (
            !$profileResponse->successful() ||
            !is_array($profileJson) ||
            ($profileJson['status'] ?? false) !== true ||
            !is_array($profileData)
        ) {
            $this->revokeBridgeToken($token);

            return back()->withErrors([
                'username' => 'Profil kampus tidak berhasil diperoleh. Silakan coba kembali.',
            ])->onlyInput('username');
        }

        /*
         * 6. MENGAMBIL IDENTITAS BERDASARKAN ROLE
         *
         * Mahasiswa menggunakan NIM.
         * Dosen menggunakan NIP.
         */
        if ($apiRole === 'mahasiswa') {
            $identityNumber = trim(
                (string) ($profileData['nim'] ?? '')
            );
        } else {
            $identityNumber = trim(
                (string) ($profileData['nip'] ?? '')
            );
        }

        $apiUsername = trim(
            (string) ($loginData['username'] ?? '')
        );

        if (
            $identityNumber === '' ||
            ($apiUsername !== '' && $identityNumber !== $apiUsername) ||
            $identityNumber !== $identifier
        ) {
            $this->revokeBridgeToken($token);

            return back()->withErrors([
                'username' => 'Identitas dari profil tidak sesuai dengan akun yang digunakan untuk login.',
            ])->onlyInput('username');
        }

        /*
         * 7. MENGAMBIL NAMA PENGGUNA
         */
        $name = trim((string) (
            $profileData['nama']
            ?? $loginData['nama']
            ?? ''
        ));

        if ($name === '') {
            $name = $identityNumber;
        }

        /*
         * 8. MENCARI AKUN LOKAL BERDASARKAN NIM/NIP
         */
        $user = User::query()
            ->where('identity_number', $identityNumber)
            ->first();

        if ($user && $user->isAdmin()) {
            $this->revokeBridgeToken($token);

            return back()->withErrors([
                'username' => 'Identitas tersebut terhubung dengan akun Admin lokal dan tidak dapat digunakan untuk login melalui API.',
            ])->onlyInput('username');
        }

        /*
         * 9. MENENTUKAN EMAIL
         *
         * Prioritas:
         * 1. Email kampus yang valid.
         * 2. Email dari profil yang valid.
         * 3. Email lokal yang sudah dimiliki akun.
         * 4. Email internal dengan domain .invalid.
         *
         * Domain .invalid digunakan agar alamat internal
         * tidak dianggap sebagai alamat email sungguhan.
         */
        $email = null;

        $emailCandidates = [
            $profileData['email_kampus'] ?? null,
            $profileData['email'] ?? null,
        ];

        foreach ($emailCandidates as $emailCandidate) {
            if (!is_string($emailCandidate)) {
                continue;
            }

            $candidate = trim($emailCandidate);

            if (
                $candidate !== '' &&
                $candidate !== '-' &&
                filter_var($candidate, FILTER_VALIDATE_EMAIL)
            ) {
                $email = strtolower($candidate);
                break;
            }
        }

        /*
         * Jika API tidak menyediakan email valid,
         * pertahankan email akun lokal yang sudah ada.
         */
        if (!$email && $user) {
            $existingEmail = trim((string) $user->email);

            if (
                $existingEmail !== '' &&
                filter_var($existingEmail, FILTER_VALIDATE_EMAIL)
            ) {
                $email = strtolower($existingEmail);
            }
        }

        /*
         * Jika akun baru tidak memiliki email,
         * buat email internal yang unik dan konsisten.
         */
        if (!$email) {
            $identityHash = hash('sha256', $identityNumber);

            $email = 'bridge-' . $apiRole . '-'
                . $identityHash . '@hakiku.invalid';
        }

        /*
         * 10. VALIDASI KEPEMILIKAN EMAIL
         */
        $emailOwner = User::query()
            ->where('email', $email)
            ->first();

        if (
            $emailOwner &&
            (!$user || $emailOwner->id !== $user->id)
        ) {
            $this->revokeBridgeToken($token);

            return back()->withErrors([
                'username' => 'Email tersebut sudah terhubung dengan akun HAKIKU lain. Hubungi Admin untuk pemeriksaan.',
            ])->onlyInput('username');
        }

        /*
         * 11. MEMBUAT ATAU MEMPERBARUI AKUN LOKAL
         */
        if (!$user) {
            $user = new User();
            $user->password = Str::random(64);
        }

        $user->name = $name;
        $user->email = $email;
        $user->identity_number = $identityNumber;
        $user->user_type = ucfirst($apiRole);
        $user->role = 'user';

        $user->save();

        /*
         * 12. MEMBUAT SESSION HAKIKU
         */
        Auth::login($user, $remember);

        $request->session()->regenerate();

        /*
         * Token API disimpan di session server.
         */
        $request->session()->put(
            'bridge_api_token',
            $token
        );

        return redirect('/my-haki');
    }

    /**
     * Logout lokal sekaligus mencoba mencabut token Bridge API.
     */
    public function logout(Request $request): RedirectResponse
    {
        $token = $request->session()->get('bridge_api_token');

        if (is_string($token) && $token !== '') {
            $this->revokeBridgeToken($token);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with(
            'success',
            'Anda telah berhasil logout.'
        );
    }

    /**
     * Mencoba mencabut token API.
     *
     * Kegagalan logout API tidak boleh menghalangi
     * proses logout lokal HAKIKU.
     */
    private function revokeBridgeToken(string $token): void
    {
        $baseUrl = rtrim(
            (string) config('services.bridge.base_url'),
            '/'
        );

        if ($baseUrl === '') {
            return;
        }

        try {
            Http::withToken($token)
                ->acceptJson()
                ->timeout(5)
                ->post($baseUrl . '/api/v2/logout');
        } catch (\Throwable $exception) {
            // Logout lokal tetap dilanjutkan.
        }
    }
}
