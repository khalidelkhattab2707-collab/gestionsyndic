<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — SyndicPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: {
                primary: { 700:'#1C4483', 800:'#14315E', 900:'#0D1F3C' },
                gold: { 400:'#F5B942', 500:'#E8A020' }
            }}}
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>*{font-family:'Inter',sans-serif}</style>
</head>
<body class="min-h-screen flex items-center justify-center" style="background:linear-gradient(135deg,#0D1F3C 0%,#1C4483 100%)">
    <div style="width:100%;max-width:400px;padding:0 16px">
        <div style="text-align:center;margin-bottom:32px">
            <div style="width:60px;height:60px;background:linear-gradient(135deg,#F5B942,#E8A020);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                <svg style="width:32px;height:32px;color:#0D1F3C" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            </div>
            <h1 style="color:#fff;font-size:24px;font-weight:700;margin-bottom:4px">SyndicPro</h1>
            <p style="color:rgba(255,255,255,.6);font-size:14px">Connexion à votre compte</p>
        </div>

        <div style="background:#fff;border-radius:16px;padding:32px;box-shadow:0 20px 50px rgba(0,0,0,.3)">
            @if($errors->any())
                <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:12px;margin-bottom:20px">
                    <p style="color:#991B1B;font-size:13px">{{ $errors->first() }}</p>
                </div>
            @endif

            @if(session('success'))
                <div style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:10px;padding:12px;margin-bottom:20px">
                    <p style="color:#166534;font-size:13px">{{ session('success') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div style="margin-bottom:20px">
                    <label style="display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:6px;text-transform:uppercase;letter-spacing:.04em">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           style="width:100%;padding:12px;border:1px solid #E2E8F0;border-radius:10px;font-size:14px;outline:none"
                           placeholder="syndic@example.com">
                </div>

                <div style="margin-bottom:20px">
                    <label style="display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:6px;text-transform:uppercase;letter-spacing:.04em">Mot de passe</label>
                    <input type="password" name="password" required
                           style="width:100%;padding:12px;border:1px solid #E2E8F0;border-radius:10px;font-size:14px;outline:none"
                           placeholder="••••••••">
                </div>

                <div style="margin-bottom:24px">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input type="checkbox" name="remember" style="width:16px;height:16px">
                        <span style="font-size:13px;color:#64748B">Se souvenir de moi</span>
                    </label>
                </div>

                <button type="submit" style="width:100%;padding:12px;background:#1C4483;color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer">
                    Se connecter
                </button>
            </form>
        </div>

        <p style="text-align:center;margin-top:24px;color:rgba(255,255,255,.4);font-size:13px">
            © 2024 SyndicPro
        </p>
    </div>
</body>
</html>