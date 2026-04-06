<?php // app/views/shared/unauthorized.php ?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Accès refusé</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
<style>
.err-page { min-height:100vh; display:flex; align-items:center; justify-content:center; background:var(--bg); }
.err-box { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:48px 40px; text-align:center; max-width:380px; box-shadow:var(--shadow); }
.err-code { font-size:64px; font-weight:600; color:var(--border); font-family:var(--font-brand); line-height:1; margin-bottom:12px; }
.err-title { font-size:20px; font-weight:600; margin-bottom:8px; }
.err-sub { font-size:14px; color:var(--text-2); margin-bottom:28px; }
</style>
</head>
<body><div class="err-page"><div class="err-box">
<div class="err-code">403</div>
<div class="err-title">Accès refusé</div>
<p class="err-sub">Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
<a href="javascript:history.back()" class="btn btn-ghost">← Retour</a>
</div></div></body></html>
