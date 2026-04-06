<?php // app/views/shared/login.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — <?= APP_NAME ?></title>
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

        html,body{
            width:100%;height:100%;
            font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',system-ui,sans-serif;
        }

        /* ── FOND SOMBRE AVEC GRILLE ── */
        body{
            background:#080d14;
            display:flex;
            align-items:center;
            justify-content:center;
            min-height:100vh;
            position:relative;
            overflow:hidden;
        }

        /* Grille de points */
        body::before{
            content:'';
            position:fixed;inset:0;
            background-image:radial-gradient(rgba(255,255,255,.07) 1px, transparent 1px);
            background-size:32px 32px;
            pointer-events:none;
        }

        /* Halos lumineux d'ambiance */
        .glow-1{
            position:fixed;
            width:600px;height:600px;border-radius:50%;
            background:radial-gradient(circle, rgba(16,185,129,.18) 0%, transparent 65%);
            top:-150px;left:-150px;
            pointer-events:none;
        }
        .glow-2{
            position:fixed;
            width:500px;height:500px;border-radius:50%;
            background:radial-gradient(circle, rgba(59,130,246,.12) 0%, transparent 65%);
            bottom:-100px;right:-100px;
            pointer-events:none;
        }
        .glow-3{
            position:fixed;
            width:300px;height:300px;border-radius:50%;
            background:radial-gradient(circle, rgba(16,185,129,.08) 0%, transparent 65%);
            bottom:30%;left:10%;
            pointer-events:none;
        }

        /* ── CARTE FLOTTANTE ── */
        .login-card{
            position:relative;z-index:10;
            width:100%;max-width:420px;
            margin:20px;
            background:rgba(15,25,40,.85);
            border:1px solid rgba(255,255,255,.1);
            border-radius:20px;
            padding:44px 40px;
            backdrop-filter:blur(20px);
            -webkit-backdrop-filter:blur(20px);
            box-shadow:
                0 0 0 1px rgba(16,185,129,.1),
                0 24px 64px rgba(0,0,0,.5),
                0 8px 24px rgba(0,0,0,.3);
        }

        /* Liseré vert en haut */
        .login-card::before{
            content:'';
            position:absolute;top:0;left:40px;right:40px;height:1px;
            background:linear-gradient(90deg,transparent,rgba(16,185,129,.6),transparent);
            border-radius:1px;
        }

        /* ── HEADER ── */
        .lc-header{text-align:center;margin-bottom:28px}

        .lc-logo{
            display:flex;flex-direction:column;align-items:center;gap:10px;
            margin:0 auto 6px;
        }
        .lc-logo-icon{
            width:60px;height:60px;
            background:linear-gradient(135deg,#0a7a54,#10b981);
            border-radius:16px;
            display:flex;align-items:center;justify-content:center;
            box-shadow:0 8px 28px rgba(16,185,129,.4), 0 0 0 1px rgba(16,185,129,.2);
            position:relative;overflow:hidden;
        }
        .lc-logo-icon::before{
            content:'';position:absolute;inset:0;
            background:linear-gradient(135deg,rgba(255,255,255,.15),transparent);
        }
        .lc-logo-name{
            font-size:28px;font-weight:700;
            color:#fff;letter-spacing:-1px;
            line-height:1;
        }
        .lc-logo-name span{color:#10b981}
        .lc-logo-dot{
            display:inline-block;width:6px;height:6px;
            background:#10b981;border-radius:50%;
            margin-left:1px;vertical-align:middle;
            margin-bottom:4px;
        }

        .lc-sub{
            font-size:13.5px;
            color:rgba(255,255,255,.35);
        }

        /* ── SÉPARATEUR ── */
        .lc-divider{
            display:flex;align-items:center;gap:12px;
            margin-bottom:28px;
        }
        .lc-divider::before,
        .lc-divider::after{
            content:'';flex:1;height:1px;
            background:rgba(255,255,255,.08);
        }
        .lc-divider span{
            font-size:11px;color:rgba(255,255,255,.2);
            text-transform:uppercase;letter-spacing:.08em;white-space:nowrap;
        }

        /* ── FORMULAIRE ── */
        .lf-group{margin-bottom:18px}

        .lf-label{
            display:block;
            font-size:12.5px;font-weight:500;
            color:rgba(255,255,255,.5);
            margin-bottom:8px;
            letter-spacing:.02em;
        }

        .lf-input-wrap{position:relative}

        .lf-icon{
            position:absolute;left:14px;top:50%;transform:translateY(-50%);
            font-size:15px;opacity:.4;pointer-events:none;
        }

        .lf-input{
            width:100%;
            padding:12px 14px 12px 42px;
            background:rgba(255,255,255,.06);
            border:1.5px solid rgba(255,255,255,.1);
            border-radius:10px;
            font-size:14px;font-family:inherit;
            color:#f1f5f9;
            outline:none;
            transition:border-color .2s, background .2s, box-shadow .2s;
        }
        .lf-input::placeholder{color:rgba(255,255,255,.2)}
        .lf-input:focus{
            border-color:rgba(16,185,129,.6);
            background:rgba(16,185,129,.06);
            box-shadow:0 0 0 3px rgba(16,185,129,.12);
        }

        /* ── BOUTON ── */
        .lf-btn{
            width:100%;
            padding:13px;
            margin-top:6px;
            background:linear-gradient(135deg,#0d9e6b,#10b981);
            color:#fff;border:none;border-radius:10px;
            font-size:14.5px;font-weight:600;font-family:inherit;
            cursor:pointer;letter-spacing:.02em;
            box-shadow:0 4px 20px rgba(16,185,129,.35);
            transition:opacity .18s, transform .12s, box-shadow .18s;
            position:relative;overflow:hidden;
        }
        .lf-btn::after{
            content:'';
            position:absolute;inset:0;
            background:linear-gradient(180deg,rgba(255,255,255,.12),transparent);
            pointer-events:none;
        }
        .lf-btn:hover{
            opacity:.92;
            box-shadow:0 6px 28px rgba(16,185,129,.45);
            transform:translateY(-1px);
        }
        .lf-btn:active{transform:translateY(0);opacity:1}

        /* ── HINT ── */
        .lf-hint{
            margin-top:24px;
            padding:11px 14px;
            background:rgba(255,255,255,.04);
            border:1px solid rgba(255,255,255,.07);
            border-radius:8px;
            font-size:11.5px;
            color:rgba(255,255,255,.3);
            text-align:center;
            line-height:1.7;
        }
        .lf-hint code{
            font-family:monospace;
            color:rgba(16,185,129,.8);
            background:rgba(16,185,129,.1);
            padding:1px 6px;border-radius:4px;
            font-size:11px;
        }

        /* ── ALERT ERREUR ── */
        .alert-danger{
            padding:11px 14px;
            border-radius:8px;
            font-size:13px;
            margin-bottom:20px;
            background:rgba(239,68,68,.12);
            color:#fca5a5;
            border:1px solid rgba(239,68,68,.25);
            display:flex;align-items:center;gap:8px;
        }

        /* ── FOOTER ── */
        .lc-footer{
            text-align:center;
            margin-top:28px;
            font-size:11px;
            color:rgba(255,255,255,.15);
        }
    </style>
</head>
<body>

<div class="glow-1"></div>
<div class="glow-2"></div>
<div class="glow-3"></div>

<div class="login-card">

    <div class="lc-header">
        <div class="lc-logo">
            <div class="lc-logo-icon">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Cube icon -->
                    <path d="M16 4L28 10V22L16 28L4 22V10L16 4Z" stroke="rgba(255,255,255,.9)" stroke-width="1.5" fill="none"/>
                    <path d="M16 4L16 28M4 10L28 10" stroke="rgba(255,255,255,.5)" stroke-width="1" stroke-dasharray="2 2"/>
                    <path d="M16 4L28 10L16 16L4 10Z" fill="rgba(255,255,255,.15)"/>
                    <!-- Arrow -->
                    <path d="M22 8L27 4M27 4H23M27 4V8" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="lc-logo-name">Stock<span>y</span><span class="lc-logo-dot"></span></div>
        </div>
        <p class="lc-sub">Connectez-vous pour accéder à votre espace</p>
    </div>

    <div class="lc-divider"><span>Identification</span></div>

    <?php if (!empty($error)): ?>
        <div class="alert-danger">
            <span>⚠</span>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="?page=login">

        <div class="lf-group">
            <label class="lf-label" for="email">Adresse email</label>
            <div class="lf-input-wrap">
                <span class="lf-icon">✉</span>
                <input class="lf-input" type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="exemple@store.com" required autofocus>
            </div>
        </div>

        <div class="lf-group">
            <label class="lf-label" for="password">Mot de passe</label>
            <div class="lf-input-wrap">
                <span class="lf-icon">🔒</span>
                <input class="lf-input" type="password" id="password" name="password"
                       placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="lf-btn">Se connecter →</button>

    </form>

    <div class="lf-hint">
        Compte test : <code>admin@store.com</code> / <code>password</code>
    </div>

    <div class="lc-footer">Stocky &copy; <?= date('Y') ?></div>

</div>

</body>
</html>
