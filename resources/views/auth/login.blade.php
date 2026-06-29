<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion – Gestion Territoriale Maroc</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
:root{--bg:#0b0f1a;--surface:#11162a;--surface-2:#161c34;--border:#252c4a;--ink:#eef1fb;--muted:#8c93b8;--brand:#7c6cff;--brand-2:#34d9c4;--gold:#f0b94d;--bad:#fb7185;}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Inter','Segoe UI',sans-serif;}
body{
    background:radial-gradient(circle at 15% 20%,rgba(124,108,255,.25),transparent 45%),
               radial-gradient(circle at 85% 80%,rgba(52,217,196,.18),transparent 45%),
               var(--bg);
    min-height:100vh;display:flex;justify-content:center;align-items:center;
}
.auth-box{
    background:var(--surface);padding:48px 42px;border-radius:24px;width:100%;max-width:430px;
    border:1px solid var(--border);box-shadow:0 30px 80px -20px rgba(0,0,0,.6);
    position:relative;overflow:hidden;
}
.auth-box::before{content:"";position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--brand),var(--brand-2),var(--gold));}
.logo{
    width:60px;height:60px;border-radius:16px;display:flex;align-items:center;justify-content:center;
    background:linear-gradient(135deg,var(--brand),var(--brand-2));font-size:26px;color:white;
    margin:0 auto 18px;box-shadow:0 10px 25px -8px rgba(124,108,255,.5);
}
h1{font-size:23px;font-weight:800;text-align:center;color:var(--ink);letter-spacing:-.4px;}
.sub{color:var(--muted);font-size:13px;text-align:center;margin:6px 0 30px;line-height:1.5;}
.form-group{margin-bottom:18px;}
.form-group label{display:block;margin-bottom:7px;font-weight:600;font-size:12.5px;color:var(--muted);text-transform:uppercase;letter-spacing:.4px;}
.form-control{width:100%;padding:12px 15px;border:1.5px solid var(--border);border-radius:12px;font-size:13.5px;outline:none;transition:all .2s;color:var(--ink);background:var(--surface-2);}
.form-control:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(124,108,255,.18);}
.form-control::placeholder{color:#5b6390;}
.btn{width:100%;padding:14px;background:linear-gradient(135deg,var(--brand),#6354e0);color:white;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;box-shadow:0 10px 20px -8px rgba(124,108,255,.5);}
.btn:hover{transform:translateY(-2px);}
.err{color:var(--bad);background:rgba(251,113,133,.1);padding:11px;border-radius:10px;margin-bottom:18px;font-size:13px;border-left:3px solid var(--bad);font-weight:500;}
.hint{margin-top:24px;font-size:12px;color:var(--muted);background:var(--surface-2);padding:13px;border-radius:12px;text-align:left;border-left:3px solid var(--gold);line-height:1.5;}
</style>
</head>
<body>
<div class="auth-box">
    <div class="logo"><i class="fa-solid fa-folder-tree"></i></div>
    <h1>Royaume du Maroc</h1>
    <p class="sub">Plateforme Intégrée de Gestion Territoriale & Communale</p>

    @if($errors->has('login'))
        <div class="err">{{ $errors->first('login') }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="form-group">
            <label>Nom d'utilisateur</label>
            <input type="text" name="username" class="form-control"
                   value="{{ old('username') }}" placeholder="Identifiant" required autofocus>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
        </div>
        <button type="submit" class="btn">S'authentifier</button>
    </form>

    <div class="hint">
        <strong>Accès Initial Administrateur :</strong><br>
        Utilisez <b>admin</b> / <b>1234</b> pour configurer la plateforme.
    </div>
</div>
</body>
</html>
