<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checklist Keamanan Aplikasi - LK10</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #222; line-height: 1.5; padding: 30px; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 3px solid #1a56db; padding-bottom: 15px; }
        .header h1 { font-size: 22px; color: #1a56db; margin-bottom: 4px; }
        .header p { font-size: 12px; color: #555; }
        .header .meta { font-size: 10px; color: #888; margin-top: 6px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead tr { background-color: #1a56db; color: #fff; }
        th { padding: 8px 10px; text-align: left; font-size: 11px; font-weight: bold; border: 1px solid #1a56db; }
        td { padding: 7px 10px; border: 1px solid #ccc; font-size: 10.5px; vertical-align: top; }
        tr:nth-child(even) td { background-color: #f4f7fc; }
        .col-no { width: 30px; text-align: center; font-weight: bold; }
        .col-status { width: 55px; text-align: center; font-weight: bold; }
        .status-done { color: #16a34a; }
        .status-warn { color: #d97706; }
        .item-name { font-weight: 600; }
        .desc { color: #444; }
        .desc code { background: #eef2ff; padding: 1px 4px; border-radius: 2px; font-size: 10px; font-family: 'Courier New', monospace; }

        .summary-section { margin-top: 20px; border: 1px solid #d1d5db; border-radius: 4px; padding: 15px; background-color: #f0f5ff; }
        .summary-section h3 { font-size: 14px; color: #1a56db; margin-bottom: 12px; }
        .summary-grid { width: 100%; }
        .summary-grid td { border: none; vertical-align: top; width: 50%; padding: 5px 10px; font-size: 10.5px; }
        .summary-grid h4 { font-size: 11px; font-weight: bold; margin-bottom: 6px; color: #333; }
        .summary-grid ul { padding-left: 16px; }
        .summary-grid li { margin-bottom: 3px; }

        .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>

<div class="header">
    <h1>Checklist Keamanan Aplikasi</h1>
    <p>Daftar periksa keamanan dasar yang telah diterapkan pada aplikasi LK10</p>
    <div class="meta">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
</div>

<table>
    <thead>
        <tr>
            <th class="col-no">#</th>
            <th>Item Keamanan</th>
            <th class="col-status">Status</th>
            <th>Penjelasan &amp; Implementasi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="col-no">1</td>
            <td class="item-name">Autentikasi Login/Register</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Register dan Login menggunakan <code>AuthController</code>. Password di-hash otomatis oleh Laravel (cast 'hashed' = bcrypt). File: <code>app/Http/Controllers/AuthController.php</code></td>
        </tr>
        <tr>
            <td class="col-no">2</td>
            <td class="item-name">Password Hashing (bcrypt)</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Password TIDAK disimpan sebagai plain text. Model User menggunakan cast <code>'password' => 'hashed'</code> yang otomatis hash dengan bcrypt.</td>
        </tr>
        <tr>
            <td class="col-no">3</td>
            <td class="item-name">Route Protection (Middleware Auth)</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Halaman Dashboard dilindungi middleware <code>auth</code>. User yang belum login akan di-redirect ke halaman login. File: <code>routes/web.php</code></td>
        </tr>
        <tr>
            <td class="col-no">4</td>
            <td class="item-name">CSRF Protection</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Setiap form POST menggunakan <code>&#64;csrf</code> token. Laravel middleware <code>VerifyCsrfToken</code> otomatis memvalidasi token. Mencegah Cross-Site Request Forgery attack.</td>
        </tr>
        <tr>
            <td class="col-no">5</td>
            <td class="item-name">XSS Protection (Output Escaping)</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Semua output menggunakan Blade <code>&#123;&#123; $var &#125;&#125;</code> yang otomatis escape HTML. TIDAK menggunakan <code>&#123;!! !!&#125;</code> untuk data dari user. Input juga divalidasi dengan max length.</td>
        </tr>
        <tr>
            <td class="col-no">6</td>
            <td class="item-name">SQL Injection Protection</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Menggunakan Eloquent ORM yang otomatis menggunakan PDO prepared statements. TIDAK ada raw query dengan input user langsung. Contoh BENAR: <code>User::where('email', $input)->first()</code></td>
        </tr>
        <tr>
            <td class="col-no">7</td>
            <td class="item-name">Validasi Input Server-Side</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Semua input divalidasi di server-side menggunakan <code>$request->validate()</code>. Rules: required, min, max, email, unique, confirmed. Validasi client-side saja TIDAK cukup karena bisa di-bypass.</td>
        </tr>
        <tr>
            <td class="col-no">8</td>
            <td class="item-name">Mass Assignment Protection</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Model User menggunakan <code>#[Fillable]</code> attribute. Hanya field name, email, password yang boleh diisi massal. Mencegah attacker menambah field seperti <code>is_admin</code> melalui form.</td>
        </tr>
        <tr>
            <td class="col-no">9</td>
            <td class="item-name">Session Security</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Session di-regenerate setelah login (mencegah Session Fixation). Session di-invalidate saat logout. Session driver menggunakan database (lebih aman dari file).</td>
        </tr>
        <tr>
            <td class="col-no">10</td>
            <td class="item-name">API Endpoint Security</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">API mengembalikan JSON tanpa field sensitif (password excluded). Validasi input diterapkan pada endpoint POST. Response format konsisten dengan status code yang benar. Endpoint: <code>GET /api/users</code>, <code>POST /api/users</code></td>
        </tr>
        <tr>
            <td class="col-no">11</td>
            <td class="item-name">Error Handling (Pesan Error Aman)</td>
            <td class="col-status status-done">Done</td>
            <td class="desc">Error login menggunakan pesan generic "Email atau password salah" (mencegah user enumeration). Di production, <code>APP_DEBUG=false</code> agar stack trace tidak bocor.</td>
        </tr>
        <tr>
            <td class="col-no">12</td>
            <td class="item-name">HTTPS (Production)</td>
            <td class="col-status status-warn">Warning</td>
            <td class="desc">Di production WAJIB menggunakan HTTPS (SSL/TLS). Set <code>APP_URL=https://</code> dan gunakan <code>URL::forceScheme('https')</code>. Tanpa HTTPS, data login bisa diintercept (Man-in-the-Middle attack).</td>
        </tr>
    </tbody>
</table>

<div class="summary-section">
    <h3>Ringkasan</h3>
    <table class="summary-grid">
        <tr>
            <td>
                <h4>Yang Sudah Diterapkan:</h4>
                <ul>
                    <li>Autentikasi (Register/Login/Logout)</li>
                    <li>Password Hashing (bcrypt)</li>
                    <li>Route Protection (middleware auth)</li>
                    <li>CSRF Token di semua form</li>
                    <li>XSS Prevention (Blade auto-escape)</li>
                    <li>SQL Injection Prevention (Eloquent ORM)</li>
                    <li>Server-side Input Validation</li>
                    <li>Mass Assignment Protection</li>
                    <li>Session Regeneration</li>
                    <li>API JSON Endpoint</li>
                </ul>
            </td>
            <td>
                <h4>Rekomendasi Tambahan (Production):</h4>
                <ul>
                    <li>HTTPS/SSL certificate</li>
                    <li>Rate limiting (throttle middleware)</li>
                    <li>Two-Factor Authentication (2FA)</li>
                    <li>Password complexity rules</li>
                    <li>Email verification</li>
                    <li>API authentication (Sanctum/Passport)</li>
                    <li>Content Security Policy (CSP) headers</li>
                    <li>Security headers (X-Frame-Options, etc.)</li>
                    <li>Regular dependency updates</li>
                    <li>Logging &amp; monitoring</li>
                </ul>
            </td>
        </tr>
    </table>
</div>

<div class="footer">
    Dokumen ini digenerate otomatis oleh sistem LK10 &mdash; Checklist Keamanan Aplikasi Dasar
</div>

</body>
</html>
