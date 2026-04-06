<?php // app/views/shared/register.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer un compte — <?= APP_NAME ?></title>
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html,body{width:100%;height:100%;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',system-ui,sans-serif}
        body{background:#080d14;display:flex;align-items:center;justify-content:center;min-height:100vh;overflow:hidden;position:relative}
        body::before{content:'';position:fixed;inset:0;background-image:radial-gradient(rgba(255,255,255,.07) 1px,transparent 1px);background-size:32px 32px;pointer-events:none}
        .glow{position:fixed;border-radius:50%;pointer-events:none}
        .g1{width:500px;height:500px;background:radial-gradient(circle,rgba(16,185,129,.15) 0%,transparent 65%);top:-120px;left:-120px}
        .g2{width:400px;height:400px;background:radial-gradient(circle,rgba(59,130,246,.1) 0%,transparent 65%);bottom:-80px;right:-80px}

        .card{position:relative;z-index:10;width:100%;max-width:440px;margin:20px;background:rgba(15,25,40,.85);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:40px;backdrop-filter:blur(20px);box-shadow:0 0 0 1px rgba(16,185,129,.1),0 24px 64px rgba(0,0,0,.5)}
        .card::before{content:'';position:absolute;top:0;left:40px;right:40px;height:1px;background:linear-gradient(90deg,transparent,rgba(16,185,129,.6),transparent)}

        .logo{display:flex;flex-direction:column;align-items:center;gap:8px;margin-bottom:28px;text-align:center}
        .logo-icon{width:50px;height:50px;background:linear-gradient(135deg,#0a7a54,#10b981);border-radius:13px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(16,185,129,.35)}
        .logo-name{font-size:22px;font-weight:700;color:#fff;letter-spacing:-1px}
        .logo-name span{color:#10b981}
        .logo-sub{font-size:13px;color:rgba(255,255,255,.35)}

        .two-col{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .group{margin-bottom:14px}
        .group.full{grid-column:1/-1}
        label{display:block;font-size:12.5px;font-weight:500;color:rgba(255,255,255,.5);margin-bottom:7px}
        input{width:100%;padding:11px 14px;background:rgba(255,255,255,.06);border:1.5px solid rgba(255,255,255,.1);border-radius:10px;font-size:14px;font-family:inherit;color:#f1f5f9;outline:none;transition:border-color .2s,box-shadow .2s}
        input::placeholder{color:rgba(255,255,255,.2)}
        input:focus{border-color:rgba(16,185,129,.6);box-shadow:0 0 0 3px rgba(16,185,129,.12);background:rgba(16,185,129,.06)}

        .btn{width:100%;padding:12px;background:linear-gradient(135deg,#0d9e6b,#10b981);color:#fff;border:none;border-radius:10px;font-size:14.5px;font-weight:600;font-family:inherit;cursor:pointer;box-shadow:0 4px 20px rgba(16,185,129,.35);margin-top:6px;transition:opacity .18s,transform .1s}
        .btn:hover{opacity:.9;transform:translateY(-1px)}

        .alert{padding:11px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;background:rgba(239,68,68,.12);color:#fca5a5;border:1px solid rgba(239,68,68,.25)}
        .login-link{text-align:center;margin-top:20px;font-size:13px;color:rgba(255,255,255,.3)}
        .login-link a{color:#10b981;text-decoration:none;font-weight:500}
        .login-link a:hover{text-decoration:underline}
        .divider{display:flex;align-items:center;gap:12px;margin:20px 0}
        .divider::before,.divider::after{content:'';flex:1;height:1px;background:rgba(255,255,255,.08)}
        .divider span{font-size:11px;color:rgba(255,255,255,.2);text-transform:uppercase;letter-spacing:.08em}
    </style>
</head>
<body>
<div class="glow g1"></div>
<div class="glow g2"></div>

<div class="card">
    <div class="logo">
        <div class="logo-icon">
            <svg width="28" height="28" viewBox="0 0 32 32" fill="none">
                <path d="M16 4L28 10V22L16 28L4 22V10L16 4Z" stroke="rgba(255,255,255,.9)" stroke-width="1.5" fill="none"/>
                <path d="M16 4L28 10L16 16L4 10Z" fill="rgba(255,255,255,.15)"/>
                <path d="M22 8L27 4M27 4H23M27 4V8" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="logo-name">Stock<span>y</span></div>
        <div class="logo-sub">Créer votre compte client</div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="?page=register">
        <div class="two-col">
            <div class="group full">
                <label>Nom complet</label>
                <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Votre nom" required autofocus>
            </div>
            <div class="group full">
                <label>Adresse email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="votre@email.com" required>
            </div>
            <div class="group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="Min. 6 caractères" required>
            </div>
            <div class="group">
                <label>Confirmer</label>
                <input type="password" name="confirm" placeholder="Répéter" required>
            </div>
        </div>
        <button type="submit" class="btn">Créer mon compte →</button>
    </form>

    <div class="divider"><span>Déjà inscrit ?</span></div>
    <div class="login-link"><a href="?page=login">← Se connecter</a></div>
</div>
</body>
</html>
