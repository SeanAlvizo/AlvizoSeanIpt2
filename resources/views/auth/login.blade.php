<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <style>
        :root { --overlay: rgba(12, 18, 30, 0.55); }
        html, body { height:100%; margin:0; font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
        body { 
            background-image: url('{{ asset('images/256d7733-6a22-4fb2-8b5b-78dab1dc89e6.jpg') }}');
            background-size: cover; background-position: center center; background-repeat: no-repeat;
            display:flex; align-items:center; justify-content:center; padding:32px;
        }

        /* Main translucent panel matching screenshot (expanded for clearer details) */
        .auth-panel {
            width: 1000px; max-width: 1000px; min-height: 72vh; background: rgba(255,255,255,0.92); border-radius:12px; padding:20px;
            box-shadow: 0 20px 30px rgba(2,6,23,0.35); display:flex; gap:48px; align-items:center;
            backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
        }

        /* Left column: logo + welcome */
    .auth-left { flex: 0 0 48%; display:flex; flex-direction:column; align-items:center; justify-content:center; }
    .auth-left img { width: 260px; max-width: 100%; height:auto; display:block; margin-bottom:18px; }
    .auth-left .welcome { font-weight:800; font-size:1.6rem; text-align:center; color:#07122a; }
        .auth-left .welcome small { display:block; font-size:1rem; margin-top:6px; color:#111827; }

        /* Right column: form */
        .auth-right { flex: 1; }
        .auth-card { background: transparent; border: none; padding:0; }
        .auth-card h2 { margin:0 0 6px 0; font-weight:800; color:#07122a; }

        label.form-label { display:block; margin-bottom:8px; font-weight:700; color:#111827; }
        .form-control { width:100%; display:block; box-sizing:border-box; padding:14px 18px; border-radius:12px; border:1px solid rgba(15,23,42,0.12); background:#fff; box-shadow: 0 4px 10px rgba(2,6,23,0.06); font-size:1rem; }
        .form-control::placeholder { color:#9ca3af; }
        .form-row { margin-bottom:18px; }

        .small-link { color:#2563eb; text-decoration:none; font-size:0.95rem; }
        .small-link:hover { text-decoration:underline; }

        .btn-primary-pill { background: linear-gradient(180deg,#2563eb,#1e40af); color:#fff; border:none; padding:10px 20px; border-radius:12px; font-weight:700; font-size:1rem; box-shadow: 0 8px 18px rgba(37,99,235,0.25); }

        /* Responsive stack */
        @media (max-width: 900px) {
            .auth-panel { flex-direction:column; padding:24px; }
            .auth-left { order:0; width:100%; }
            .auth-right { width:100%; }
            .auth-left img { width:180px; }
            .auth-left .welcome { font-size:1.15rem; }
        }
    </style>
    <script>
        // prevent FOUC of background on slow loads
        document.documentElement.style.visibility = 'hidden';
        window.addEventListener('load', function(){ document.documentElement.style.visibility = 'visible'; });
    </script>
    <!-- Open Graph for nicer previews -->
    <meta property="og:title" content="Login" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="{{ url('/images/256d7733-6a22-4fb2-8b5b-78dab1dc89e6.jpg') }}" />
    <meta property="og:url" content="{{ url('/login') }}" />
</head>
<body>
    <section>
        <div class="auth-panel">
            <div class="auth-left">
                <img src="{{ asset('images/father-saturnino-urios-university-removebg-preview (1).png') }}" alt="FSU crest" />
                <div class="welcome">Welcome to the
                    <small>Father Saturnino Urios University</small>
                </div>
            </div>

            <div class="auth-right">
                <div class="auth-card">
                    <h2>Login</h2>
                    <p style="margin:8px 0 20px 0;color:#374151;">Please sign in to your account</p>

                    <form method="post" action="{{ route('login.attempt') }}">
                        @csrf
                        <div class="form-row">
                            <label class="form-label">Username</label>
                            <input class="form-control" type="text" name="login" placeholder="Enter your username" required>
                        </div>

                        <div class="form-row">
                            <label class="form-label">Password</label>
                            <input class="form-control" type="password" name="password" placeholder="Enter your password" required>
                        </div>

                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                            <a href="#" class="small-link">Forgot Password?</a>
                            <!-- empty spacer to keep layout balanced -->
                            <div></div>
                        </div>

                        <button class="btn-primary-pill" type="submit">Login</button>
                    </form>

                    <p style="text-align:center; margin-top:18px; color:#374151;">Need an account? <a href="#" class="small-link">SIGN UP</a></p>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>


