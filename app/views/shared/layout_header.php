<?php
// app/views/shared/layout_header.php
$user     = User::currentUser();
$role     = $user['role']  ?? 'vendor';
$name     = $user['name']  ?? '';
$words    = array_filter(explode(' ', $name));
$initials = implode('', array_map(fn($w) => strtoupper($w[0]), array_slice($words, 0, 2)));
$roleLabel = match($role) {
    'admin'    => 'Administrateur',
    'vendor'   => 'Vendeur',
    'supplier' => 'Fournisseur',
    default    => $role,
};
$active = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Stocky') ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <meta name="base-url" content="<?= BASE_URL ?>">
    <style>
        /* ── CSS critique layout — rendu immédiat ── */
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',system-ui,sans-serif;background:#f0f2f5;color:#0f172a}

        .layout{display:flex;min-height:100vh}

        /* SIDEBAR */
        .sidebar{
            width:248px;flex-shrink:0;
            background:#0f1923;
            display:flex;flex-direction:column;
            position:sticky;top:0;height:100vh;
            border-right:1px solid rgba(255,255,255,.04);
        }
        .sidebar-brand{
            padding:20px 16px 16px;
            border-bottom:1px solid rgba(255,255,255,.06);
            display:flex;align-items:center;gap:10px;
        }
        .sb-logo{
            width:30px;height:24px;flex-shrink:0;
            display:flex;align-items:center;justify-content:center;
            filter:drop-shadow(0 2px 6px rgba(16,185,129,.5));
        }
        .sb-logo img{ width:100%;height:100%;object-fit:contain; }
        .sb-name{font-family:Georgia,serif;font-size:18px;color:#fff;letter-spacing:-.3px}
        .sb-name span{color:#10b981}

        .sidebar nav{flex:1;padding:12px 10px;overflow-y:auto}
        .nav-section{
            font-size:10px;font-weight:600;text-transform:uppercase;
            letter-spacing:.1em;color:rgba(255,255,255,.25);
            padding:14px 10px 5px;
        }
        .nav-section:first-child{padding-top:4px}
        .sidebar nav a{
            display:flex;align-items:center;gap:10px;
            padding:9px 12px;border-radius:6px;
            color:rgba(255,255,255,.5);
            text-decoration:none;font-size:13.5px;font-weight:400;
            transition:background .15s,color .15s;
            margin-bottom:2px;
        }
        .sidebar nav a:hover{background:rgba(255,255,255,.06);color:rgba(255,255,255,.85)}
        .sidebar nav a.active{
            background:rgba(16,185,129,.15);
            color:#10b981;font-weight:500;
        }
        .nav-icon{font-size:15px;width:18px;text-align:center;flex-shrink:0}

        .sidebar-footer{
            padding:12px 14px;
            border-top:1px solid rgba(255,255,255,.06);
            display:flex;align-items:center;gap:10px;
        }
        .sf-avatar{
            width:32px;height:32px;border-radius:50%;
            background:rgba(16,185,129,.2);
            display:flex;align-items:center;justify-content:center;
            font-size:12px;font-weight:600;color:#10b981;
            flex-shrink:0;
        }
        .sf-info{flex:1;min-width:0}
        .sf-name{font-size:13px;font-weight:500;color:rgba(255,255,255,.8);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .sf-role{font-size:11px;color:rgba(255,255,255,.3)}
        .sf-logout{color:rgba(255,255,255,.25);text-decoration:none;font-size:18px;transition:color .15s;padding:0 2px}
        .sf-logout:hover{color:#ef4444}

        /* MAIN */
        .main{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:0}
        .topbar{
            height:58px;background:#fff;
            border-bottom:1px solid #e2e8f0;
            padding:0 24px;
            display:flex;align-items:center;justify-content:space-between;
            flex-shrink:0;
        }
        .topbar-title{font-size:16px;font-weight:600;color:#0f172a}
        .topbar-badge{
            font-size:12px;color:#64748b;background:#f8fafc;
            border:1px solid #e2e8f0;border-radius:99px;padding:4px 12px;
        }
        .content{flex:1;padding:24px;overflow-y:auto}

        /* scrollbar */
        ::-webkit-scrollbar{width:5px;height:5px}
        ::-webkit-scrollbar-track{background:transparent}
        ::-webkit-scrollbar-thumb{background:#e2e8f0;border-radius:99px}

        @media(max-width:900px){.sidebar{display:none}}
    </style>
</head>
<body>
<div class="layout">

<!-- ── SIDEBAR ─────────────────────────────────────── -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sb-logo"><img src="<?= BASE_URL ?>/img/logo_cube_sm.png" alt="logo"></div>
        <span class="sb-name">Stocky</span>
    </div>

    <nav>
        <?php if ($role === 'admin'): ?>
            <p class="nav-section">Tableau de bord</p>
            <a href="?page=dashboard" class="<?= $active === 'dashboard' ? 'active' : '' ?>">
                <span class="nav-icon">📊</span> Vue d'ensemble
            </a>
            <p class="nav-section">Catalogue</p>
            <a href="?page=products" class="<?= $active === 'products' ? 'active' : '' ?>">
                <span class="nav-icon">📦</span> Produits & Stock
            </a>
            <a href="?page=sales_history" class="<?= $active === 'sales' ? 'active' : '' ?>">
                <span class="nav-icon">🧾</span> Historique ventes
            </a>
            <p class="nav-section">Administration</p>
            <a href="?page=users" class="<?= $active === 'users' ? 'active' : '' ?>">
                <span class="nav-icon">👥</span> Utilisateurs
            </a>
            <a href="?page=admin_orders" class="<?= $active === 'orders' ? 'active' : '' ?>">
                <span class="nav-icon">📦</span> Commandes clients
            </a>
        <?php elseif ($role === 'vendor'): ?>
            <p class="nav-section">Caisse</p>
            <a href="?page=pos" class="<?= $active === 'pos' ? 'active' : '' ?>">
                <span class="nav-icon">🛒</span> Nouvelle vente
            </a>
            <a href="?page=sales_history" class="<?= $active === 'sales' ? 'active' : '' ?>">
                <span class="nav-icon">🧾</span> Mes ventes
            </a>
            <a href="?page=vendor_stats" class="<?= $active === 'vendor_stats' ? 'active' : '' ?>">
                <span class="nav-icon">📊</span> Mes stats
            </a>
        <?php elseif ($role === 'client'): ?>
            <p class="nav-section">Boutique</p>
            <a href="?page=shop" class="<?= $active === 'shop' ? 'active' : '' ?>">
                <span class="nav-icon">🛍️</span> Catalogue
            </a>
            <a href="?page=my_orders" class="<?= $active === 'my_orders' ? 'active' : '' ?>">
                <span class="nav-icon">📦</span> Mes commandes
            </a>
        <?php elseif ($role === 'supplier'): ?>
            <p class="nav-section">Fournisseur</p>
            <a href="?page=supplier_stock" class="<?= $active === 'supplier_stock' ? 'active' : '' ?>">
                <span class="nav-icon">📋</span> Mes produits
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="sf-avatar"><?= htmlspecialchars($initials ?: '?') ?></div>
        <div class="sf-info">
            <div class="sf-name"><?= htmlspecialchars($name) ?></div>
            <div class="sf-role"><?= $roleLabel ?></div>
        </div>
        <a href="?page=logout" class="sf-logout" title="Déconnexion">⇥</a>
    </div>
</aside>

<!-- ── MAIN ────────────────────────────────────────── -->
<div class="main">
    <div class="topbar">
        <span class="topbar-title"><?= htmlspecialchars($pageTitle ?? '') ?></span>
        <span class="topbar-badge"><?= date('d/m/Y') ?></span>
    </div>
    <div class="content">
