<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Saung Lembayung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--ungu-tua:#3B1D6E;--ungu:#6C3FC5;--lavender:#C9B6F2;--ungu-pucat:#F3EEFC;--putih-hangat:#FAF8FF;--abu:#6F6F7A;--abu-muda:#E7E5EE;--abu-gelap:#2B2B36;}
        *{box-sizing:border-box}
        body{margin:0;font-family:'Plus Jakarta Sans',sans-serif;background:var(--putih-hangat);color:var(--abu-gelap);min-height:100vh}
        .login-wrap{min-height:100vh;display:grid;grid-template-columns:1.05fr .95fr}
        .login-visual{
            position:relative;overflow:hidden;padding:3rem;
            background-image:url('{{ asset('images/saung.jpeg') }}');
            background-size:cover;background-position:center;background-repeat:no-repeat;
            color:#fff;display:flex;flex-direction:column;justify-content:space-between;
        }
        .login-visual::before{
            content:'';position:absolute;inset:0;
            background:rgba(0,0,0,.45);pointer-events:none;z-index:0;
        }
        .login-visual .ornament{position:absolute;right:-80px;top:-80px;width:320px;height:320px;border:1px solid rgba(201,182,242,.25);border-radius:50%}
        .login-visual .ornament::before{content:'';position:absolute;inset:40px;border:1px solid rgba(201,182,242,.2);border-radius:50%}
        .login-visual .ornament::after{content:'';position:absolute;inset:90px;border:1px solid rgba(201,182,242,.15);border-radius:50%}
        .brand-login{display:flex;align-items:center;gap:.8rem;font-family:'Fraunces',Georgia,serif;font-size:1.6rem;font-weight:700;color:#fff;text-decoration:none;position:relative;z-index:1}
        .brand-mark{width:44px;height:44px;border-radius:14px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.2);display:grid;place-items:center}
        .visual-center{position:relative;z-index:1;max-width:480px;padding:2rem 0}
        .visual-eyebrow{display:inline-flex;align-items:center;gap:.6rem;font-size:.72rem;font-weight:800;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,255,255,.82);margin-bottom:1.2rem}
        .visual-eyebrow::before{content:'';width:26px;height:2px;background:rgba(255,255,255,.82)}
        .visual-title{font-family:'Fraunces',Georgia,serif;font-size:clamp(2.2rem,4.5vw,3.8rem);line-height:1.1;margin:0 0 1.2rem}
        .visual-title span{color:#fff;font-style:italic}
        .visual-desc{color:rgba(255,255,255,.9);line-height:1.9;font-size:1rem;max-width:400px}
        .visual-quote{position:relative;z-index:1;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:20px;padding:1.4rem 1.5rem;backdrop-filter:blur(6px);max-width:440px}
        .visual-quote p{margin:0;color:rgba(255,255,255,.95);line-height:1.8;font-size:.92rem;font-style:italic}
        .visual-quote .qmark{font-family:'Fraunces',Georgia,serif;font-size:3rem;line-height:1;color:rgba(255,255,255,.65);opacity:.6;display:block;margin-bottom:.2rem}
        .login-form-side{display:flex;align-items:center;justify-content:center;padding:2.5rem 1.5rem;background:var(--putih-hangat)}
        .login-card{width:100%;max-width:460px}
        .login-card .badge-admin{display:inline-flex;align-items:center;gap:.5rem;background:var(--ungu-pucat);color:var(--ungu);padding:.5rem 1rem;border-radius:999px;font-size:.72rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.2rem}
        .login-card h1{font-family:'Fraunces',Georgia,serif;font-size:2.4rem;color:var(--ungu-tua);margin:0 0 .5rem;line-height:1.15}
        .login-card .sub{color:var(--abu);line-height:1.8;margin-bottom:2rem}
        .form-label{font-weight:700;font-size:.85rem;color:var(--abu-gelap);margin-bottom:.45rem}
        .form-control{border:1px solid var(--abu-muda);border-radius:14px;padding:.85rem 1rem;font-size:.92rem;background:#fff;transition:all .25s}
        .form-control:focus{border-color:var(--lavender);box-shadow:0 0 0 4px rgba(201,182,242,.25)}
        .form-control.is-invalid{border-color:#E7AEB4}
        .input-icon-wrap{position:relative}
        .input-icon-wrap .bi{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#9A96A3;font-size:1rem}
        .input-icon-wrap .form-control{padding-left:2.8rem}
        .btn-toggle-pass{position:absolute;right:.6rem;top:50%;transform:translateY(-50%);border:none;background:none;color:var(--abu);padding:.4rem .5rem;border-radius:8px}
        .btn-toggle-pass:hover{color:var(--ungu);background:var(--ungu-pucat)}
        .btn-login{width:100%;background:var(--ungu);color:#fff;border:none;border-radius:14px;padding:.95rem 1rem;font-weight:800;font-size:.95rem;transition:all .25s;margin-top:.5rem}
        .btn-login:hover{background:var(--ungu-tua);transform:translateY(-2px);box-shadow:0 10px 24px rgba(108,63,197,.25)}
        .login-footer-link{display:inline-flex;align-items:center;gap:.4rem;color:var(--abu);font-size:.86rem;font-weight:600;text-decoration:none;margin-top:1.5rem}
        .login-footer-link:hover{color:var(--ungu)}
        .alert-auth{border:none;border-radius:14px;padding:.9rem 1rem;font-size:.88rem}
        .remember-wrap label{font-size:.85rem;color:var(--abu)}
        .form-check-input:checked{background-color:var(--ungu);border-color:var(--ungu)}
        .form-check-input:focus{box-shadow:0 0 0 4px rgba(201,182,242,.25);border-color:var(--lavender)}
        .demo-cred{margin-top:1.25rem;background:var(--ungu-pucat);border:1px solid #E6DAF8;border-radius:16px;padding:1rem 1rem}
        .demo-cred-title{font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--ungu);margin-bottom:.65rem;display:flex;align-items:center;gap:.45rem}
        .demo-cred-row{display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.35rem 0;font-size:.84rem;color:var(--abu-gelap)}
        .demo-cred-row .k{color:var(--abu);min-width:74px}
        .demo-cred code{background:#fff;color:var(--ungu-tua);padding:.2rem .5rem;border-radius:8px;border:1px solid #EAE2F7;font-size:.82rem;font-weight:700}
        .btn-fill-demo{margin-top:.75rem;width:100%;background:#fff;color:var(--ungu);border:1px solid #D9C9F3;border-radius:10px;padding:.6rem .9rem;font-size:.8rem;font-weight:700;transition:all .2s}
        .btn-fill-demo:hover{background:#F8F4FF;border-color:var(--lavender)}
        @media (max-width: 991px){
            .login-wrap{grid-template-columns:1fr}
            .login-visual{min-height:340px;padding:2rem 1.5rem}
            .visual-center{padding:1.5rem 0}
            .visual-quote{display:none}
        }
        @media (max-width: 480px){
            .login-visual{min-height:280px}
            .login-card h1{font-size:2rem}
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-visual">
            <div class="ornament" aria-hidden="true"></div>
            <a href="{{ route('home') }}" class="brand-login">
                <span class="brand-mark"><i class="bi bi-flower2"></i></span>
                Saung Lembayung
            </a>
            <div class="visual-center">
                <div class="visual-eyebrow">Panel Pengelola</div>
                <h2 class="visual-title">Kelola rasa,<br><span>jaga tradisi.</span></h2>
                <p class="visual-desc">Masuk ke dashboard admin untuk mengelola data menu, memperbarui harga, dan menjaga daftar hidangan Saung Lembayung tetap rapi.</p>
            </div>
            <div class="visual-quote">
                <span class="qmark">"</span>
                <p>Masakan Sunda bukan hanya soal rasa, tapi tentang kehangatan yang membuat orang ingin pulang lagi.</p>
            </div>
        </div>

        <div class="login-form-side">
            <div class="login-card">
                <span class="badge-admin"><i class="bi bi-shield-lock"></i> Admin Area</span>
                <h1>Selamat datang</h1>
                <p class="sub">Silakan masuk menggunakan akun admin untuk mengelola data menu restoran.</p>

                @if(session('success'))
                    <div class="alert alert-success alert-auth mb-3"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
                @endif

                @if($errors->any() && !$errors->has('username') && !$errors->has('password'))
                    <div class="alert alert-danger alert-auth mb-3">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-person"></i>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus autocomplete="username">
                        </div>
                        @error('username')
                            <div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-lock"></i>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password" style="padding-right:3rem;">
                            <button type="button" class="btn-toggle-pass" id="togglePassword" aria-label="Tampilkan password">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 remember-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="btn-login"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard</button>
                </form>

                <div class="demo-cred" aria-label="Informasi akun demo admin">
                    <div class="demo-cred-title"><i class="bi bi-info-circle-fill"></i> Akun Demo Admin</div>
                    <div class="demo-cred-row">
                        <span class="k">Username</span>
                        <code id="demoUsername">admin</code>
                    </div>
                    <div class="demo-cred-row">
                        <span class="k">Password</span>
                        <code id="demoPassword">admin123</code>
                    </div>
                    <button type="button" class="btn-fill-demo" id="fillDemoBtn"><i class="bi bi-magic me-1"></i> Isi Otomatis</button>
                </div>

                <a href="{{ route('home') }}" class="login-footer-link"><i class="bi bi-arrow-left"></i> Kembali ke halaman utama</a>
            </div>
        </div>
    </div>

    <script>
        (function(){
            const btn = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if(btn && input){
                btn.addEventListener('click', function(){
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
                    btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                });
            }

            const fillBtn = document.getElementById('fillDemoBtn');
            const userInput = document.getElementById('username');
            const demoUser = document.getElementById('demoUsername');
            const demoPass = document.getElementById('demoPassword');
            if(fillBtn && userInput && input && demoUser && demoPass){
                fillBtn.addEventListener('click', function(){
                    userInput.value = demoUser.textContent.trim();
                    input.value = demoPass.textContent.trim();
                    userInput.focus();
                });
            }
        })();
    </script>
</body>
</html>