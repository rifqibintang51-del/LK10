@extends('layouts.app')

@section('title', 'Security Checklist - LK10')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-800 mb-2 flex items-center gap-3">
                    <i class="fa-solid fa-shield-halved text-indigo-500"></i> Checklist Keamanan Aplikasi
                </h1>
                <p class="text-slate-500">Daftar periksa keamanan dasar yang telah diterapkan pada aplikasi LK10.</p>
            </div>
            <a href="{{ route('security-checklist.pdf') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2.5 rounded-md shadow-sm transition text-sm">
                <i class="fa-solid fa-file-pdf"></i> Download PDF
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-100">
                        <th class="border border-slate-200 px-4 py-3 text-left w-12">#</th>
                        <th class="border border-slate-200 px-4 py-3 text-left">Item Keamanan</th>
                        <th class="border border-slate-200 px-4 py-3 text-left w-24 text-center">Status</th>
                        <th class="border border-slate-200 px-4 py-3 text-left">Penjelasan & Implementasi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-slate-200 px-4 py-3 font-bold">1</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">Autentikasi Login/Register</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Register dan Login menggunakan <code class="bg-slate-100 px-1 rounded text-xs">AuthController</code>.
                            Password di-hash otomatis oleh Laravel (cast 'hashed' = bcrypt).
                            File: <code class="bg-slate-100 px-1 rounded text-xs">app/Http/Controllers/AuthController.php</code>
                        </td>
                    </tr>

                    <tr class="bg-slate-50/50">
                        <td class="border border-slate-200 px-4 py-3 font-bold">2</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">Password Hashing (bcrypt)</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Password TIDAK disimpan sebagai plain text.
                            Model User menggunakan cast <code class="bg-slate-100 px-1 rounded text-xs">'password' => 'hashed'</code> yang otomatis hash dengan bcrypt.
                        </td>
                    </tr>

                    <tr>
                        <td class="border border-slate-200 px-4 py-3 font-bold">3</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">Route Protection (Middleware Auth)</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Halaman Dashboard dilindungi middleware <code class="bg-slate-100 px-1 rounded text-xs">auth</code>.
                            User yang belum login akan di-redirect ke halaman login.
                            File: <code class="bg-slate-100 px-1 rounded text-xs">routes/web.php</code>
                        </td>
                    </tr>

                    <tr class="bg-slate-50/50">
                        <td class="border border-slate-200 px-4 py-3 font-bold">4</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">CSRF Protection</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Setiap form POST menggunakan <code class="bg-slate-100 px-1 rounded text-xs">&#64;csrf</code> token.
                            Laravel middleware <code class="bg-slate-100 px-1 rounded text-xs">VerifyCsrfToken</code> otomatis memvalidasi token.
                            Mencegah Cross-Site Request Forgery attack.
                        </td>
                    </tr>

                    <tr>
                        <td class="border border-slate-200 px-4 py-3 font-bold">5</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">XSS Protection (Output Escaping)</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Semua output menggunakan Blade <code class="bg-slate-100 px-1 rounded text-xs">&#123;&#123; $var &#125;&#125;</code> yang otomatis escape HTML.
                            TIDAK menggunakan <code class="bg-slate-100 px-1 rounded text-xs">&#123;!! !!&#125;</code> untuk data dari user.
                            Input juga divalidasi dengan max length untuk membatasi payload XSS.
                        </td>
                    </tr>

                    <tr class="bg-slate-50/50">
                        <td class="border border-slate-200 px-4 py-3 font-bold">6</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">SQL Injection Protection</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Menggunakan Eloquent ORM yang otomatis menggunakan PDO prepared statements.
                            TIDAK ada raw query dengan input user langsung.
                            <br><strong>Contoh SALAH:</strong> <code class="bg-rose-50 px-1 rounded text-xs text-rose-600">DB::select("WHERE email = '$input'")</code>
                            <br><strong>Contoh BENAR:</strong> <code class="bg-emerald-50 px-1 rounded text-xs text-emerald-600">User::where('email', $input)->first()</code>
                        </td>
                    </tr>

                    <tr>
                        <td class="border border-slate-200 px-4 py-3 font-bold">7</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">Validasi Input Server-Side</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Semua input divalidasi di server-side menggunakan <code class="bg-slate-100 px-1 rounded text-xs">$request->validate()</code>.
                            Rules: required, min, max, email, unique, confirmed.
                            Validasi client-side (HTML5) saja TIDAK cukup karena bisa di-bypass.
                        </td>
                    </tr>

                    <tr class="bg-slate-50/50">
                        <td class="border border-slate-200 px-4 py-3 font-bold">8</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">Mass Assignment Protection</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Model User menggunakan <code class="bg-slate-100 px-1 rounded text-xs">#[Fillable]</code> attribute.
                            Hanya field name, email, password yang boleh diisi massal.
                            Mencegah attacker menambah field seperti <code class="bg-slate-100 px-1 rounded text-xs">is_admin</code> melalui form.
                        </td>
                    </tr>

                    <tr>
                        <td class="border border-slate-200 px-4 py-3 font-bold">9</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">Session Security</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Session di-regenerate setelah login (mencegah Session Fixation).
                            Session di-invalidate saat logout.
                            Session driver menggunakan database (lebih aman dari file).
                        </td>
                    </tr>

                    <tr class="bg-slate-50/50">
                        <td class="border border-slate-200 px-4 py-3 font-bold">10</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">API Endpoint Security</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            API mengembalikan JSON tanpa field sensitif (password excluded).
                            Validasi input diterapkan pada endpoint POST.
                            Response format konsisten dengan status code yang benar.
                            Endpoint: <code class="bg-slate-100 px-1 rounded text-xs">GET /api/users</code>, <code class="bg-slate-100 px-1 rounded text-xs">POST /api/users</code>
                        </td>
                    </tr>

                    <tr>
                        <td class="border border-slate-200 px-4 py-3 font-bold">11</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">Error Handling (Pesan Error Aman)</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-circle-check text-emerald-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Error login menggunakan pesan generic "Email atau password salah"
                            (mencegah user enumeration).
                            Di production, APP_DEBUG=false agar stack trace tidak bocor.
                        </td>
                    </tr>

                    <tr class="bg-slate-50/50">
                        <td class="border border-slate-200 px-4 py-3 font-bold">12</td>
                        <td class="border border-slate-200 px-4 py-3 font-medium">HTTPS (Production)</td>
                        <td class="border border-slate-200 px-4 py-3 text-center"><i class="fa-solid fa-triangle-exclamation text-amber-500"></i></td>
                        <td class="border border-slate-200 px-4 py-3 text-slate-600">
                            Di production WAJIB menggunakan HTTPS (SSL/TLS).
                            Set <code class="bg-slate-100 px-1 rounded text-xs">APP_URL=https://</code> dan gunakan <code class="bg-slate-100 px-1 rounded text-xs">URL::forceScheme('https')</code>.
                            Tanpa HTTPS, data login bisa diintercept (Man-in-the-Middle attack).
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-8 bg-slate-50 border border-slate-200 rounded-lg p-6">
            <h3 class="font-semibold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-clipboard-list text-indigo-500"></i> Ringkasan
            </h3>
            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div>
                    <h4 class="font-medium text-slate-700 mb-2">Yang Sudah Diterapkan:</h4>
                    <ul class="space-y-1.5 text-slate-600">
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Autentikasi (Register/Login/Logout)</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Password Hashing (bcrypt)</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Route Protection (middleware auth)</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>CSRF Token di semua form</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>XSS Prevention (Blade auto-escape)</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>SQL Injection Prevention (Eloquent ORM)</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Server-side Input Validation</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Mass Assignment Protection</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Session Regeneration</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>API JSON Endpoint</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-medium text-slate-700 mb-2">Rekomendasi Tambahan (Production):</h4>
                    <ul class="space-y-1.5 text-slate-600">
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>HTTPS/SSL certificate</li>
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>Rate limiting (throttle middleware)</li>
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>Two-Factor Authentication (2FA)</li>
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>Password complexity rules</li>
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>Email verification</li>
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>API authentication (Sanctum/Passport)</li>
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>Content Security Policy (CSP) headers</li>
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>Security headers (X-Frame-Options, etc.)</li>
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>Regular dependency updates</li>
                        <li><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 text-xs"></i>Logging & monitoring</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
