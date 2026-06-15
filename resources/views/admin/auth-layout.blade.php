<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') - La Monu</title>
    <link rel="stylesheet" href="{{ asset('admin/admin.css') }}">
    <style>
        :root{
            --lm-cream: #fbf4ea;
            --lm-ivory: #fffdf9;
            --lm-champagne: #cbb08a;
            --lm-brown: #3a281d;
            --lm-muted: #7a6656;
            --lm-border: rgba(218, 180, 130, 0.18);
        }

        *{box-sizing:border-box}
        body.auth-body{
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            background: linear-gradient(180deg, var(--lm-cream) 0%, #f4ede5 100%);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:32px;
            color:var(--lm-brown);
        }

        .auth-container{width:100%;max-width:480px}

        .auth-card{
            background:var(--lm-ivory);
            border-radius:14px;
            padding:28px;
            box-shadow:0 10px 30px rgba(34,22,12,0.06);
            border:1px solid var(--lm-border);
        }

        .auth-brand{ text-align:center; margin-bottom:18px }
        .auth-brand h1{ margin:0; font-size:28px; color:var(--lm-brown); letter-spacing:0.04em }
        .auth-brand p{ margin:6px 0 0; color:var(--lm-muted); font-size:13px }

        .form-group{ margin-bottom:14px }
        label{ display:block; margin-bottom:6px; font-weight:600; color:var(--lm-brown); font-size:13px }

        input[type="email"], input[type="password"]{
            width:100%; padding:11px 12px; border-radius:8px; border:1px solid rgba(0,0,0,0.06);
            background: #fff; font-size:14px; color:var(--lm-brown);
        }
        input:focus{ outline:none; box-shadow:0 6px 18px rgba(34,22,12,0.06); border-color:var(--lm-champagne) }

        .form-row{ display:flex; align-items:center; justify-content:space-between; gap:12px }

        .remember { display:flex; align-items:center; gap:8px; color:var(--lm-muted); font-size:13px }

        .btn-primary{ display:inline-flex; align-items:center; justify-content:center; gap:8px; width:100%; padding:10px 14px; border-radius:10px; border:none; background:var(--lm-champagne); color:#fff; font-weight:700; font-size:15px }
        .btn-primary:hover{ background:#b19060 }

        .text-link{ color:var(--lm-brown); text-decoration:underline; font-size:13px }

        .alert{ padding:12px 14px; border-radius:8px; margin-bottom:12px; font-size:13px }
        .alert-error{ background:#fff1f0; color:#7a2b2b; border:1px solid rgba(218,148,131,0.12) }
        .alert-success{ background:#f2fff4; color:#1f6b2e; border:1px solid rgba(168,213,155,0.12) }

        .error-message{ color:#c0392b; font-size:13px; margin-top:6px }

        @media (max-width:480px){ .auth-container{padding:0 12px} .auth-card{padding:18px} }
    </style>
</head>
<body class="auth-body">
    <div class="auth-container">
        @yield('content')
    </div>
</body>
</html>
