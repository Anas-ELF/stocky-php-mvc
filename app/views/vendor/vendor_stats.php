<?php
// app/views/vendor/vendor_stats.php
$pageTitle  = 'Mes statistiques';
$activeMenu = 'vendor_stats';
require APP_PATH . '/views/shared/layout_header.php';
?>
<style>
.stats-grid2 { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:14px; margin-bottom:22px; }
.kpi { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:20px; position:relative; overflow:hidden; }
.kpi::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; border-radius:var(--radius-lg) var(--radius-lg) 0 0; }
.kpi.green::before{background:var(--success)} .kpi.blue::before{background:var(--info)}
.kpi.amber::before{background:var(--warning)} .kpi.purple::before{background:#8b5cf6}
.kpi.teal::before{background:#0d9e6b}
.kpi-icon  { font-size:22px; margin-bottom:8px; }
.kpi-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--text-3); }
.kpi-value { font-size:26px; font-weight:700; color:var(--text); margin-top:4px; line-height:1.1; }
.kpi.green .kpi-value{color:var(--success)} .kpi.blue .kpi-value{color:var(--info)}
.kpi.amber .kpi-value{color:var(--warning)} .kpi.purple .kpi-value{color:#8b5cf6}
.kpi.teal  .kpi-value{color:#0d9e6b}
.kpi-sub   { font-size:11px; color:var(--text-3); margin-top:4px; }

.two-col { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:22px; }
.month-table { width:100%; border-collapse:collapse; }
.month-table th { padding:9px 14px; text-align:left; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--text-3); border-bottom:1px solid var(--border); background:var(--surface-2); }
.month-table td { padding:11px 14px; font-size:13.5px; border-bottom:1px solid var(--border); }
.month-table tr:last-child td { border-bottom:none; }
.month-table tbody tr:hover { background:var(--surface-2); }

.bar-row { display:flex; align-items:center; gap:10px; padding:8px 0; border-bottom:1px solid var(--border); }
.bar-row:last-child { border-bottom:none; }
.bar-label { width:130px; font-size:13px; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; flex-shrink:0; }
.bar-wrap   { flex:1; height:8px; background:var(--surface-2); border-radius:99px; overflow:hidden; }
.bar-fill   { height:100%; border-radius:99px; background:var(--accent); }
.bar-val    { font-size:12px; font-weight:600; color:var(--text-2); width:70px; text-align:right; flex-shrink:0; }
</style>

<!-- KPI TODAY -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px">
    <div>
        <h2 style="font-size:18px;font-weight:700;color:var(--text)">Bonjour, <?= htmlspecialchars(User::currentUser()['name']) ?> 👋</h2>
        <p style="font-size:13px;color:var(--text-3);margin-top:3px">Voici vos performances de vente</p>
    </div>
    <a href="?page=pos" class="btn btn-success">🛒 Nouvelle vente</a>
</div>

<div class="stats-grid2">
    <div class="kpi teal">
        <div class="kpi-icon">🛒</div>
        <div class="kpi-label">Ventes aujourd'hui</div>
        <div class="kpi-value"><?= (int)$vendorStats['today_sales'] ?></div>
        <div class="kpi-sub"><?= number_format($vendorStats['today_revenue'], 2, ',', ' ') ?> DH TTC</div>
    </div>
    <div class="kpi blue">
        <div class="kpi-icon">📊</div>
        <div class="kpi-label">Total ventes</div>
        <div class="kpi-value"><?= (int)$vendorStats['total_sales'] ?></div>
        <div class="kpi-sub">depuis le début</div>
    </div>
    <div class="kpi green">
        <div class="kpi-icon">💰</div>
        <div class="kpi-label">CA Total</div>
        <div class="kpi-value"><?= number_format($vendorStats['total_revenue'], 0, ',', ' ') ?></div>
        <div class="kpi-sub">DH TTC</div>
    </div>
    <div class="kpi amber">
        <div class="kpi-icon">📈</div>
        <div class="kpi-label">Panier moyen</div>
        <div class="kpi-value"><?= number_format($vendorStats['avg_sale'], 0, ',', ' ') ?></div>
        <div class="kpi-sub">DH TTC / vente</div>
    </div>
    <div class="kpi purple">
        <div class="kpi-icon">🏆</div>
        <div class="kpi-label">Meilleure vente</div>
        <div class="kpi-value"><?= number_format($vendorStats['best_sale'], 0, ',', ' ') ?></div>
        <div class="kpi-sub">DH TTC</div>
    </div>
</div>

<!-- Tableau & Top produits -->
<div class="two-col">
    <!-- CA par mois -->
    <div class="card">
        <div class="card-title" style="margin-bottom:14px">📅 CA par mois</div>
        <?php if (empty($monthStats)): ?>
            <p style="color:var(--text-3);font-size:13px">Aucune vente enregistrée.</p>
        <?php else: ?>
        <div class="table-wrap">
        <table class="month-table">
            <thead><tr><th>Mois</th><th>Ventes</th><th>CA TTC</th></tr></thead>
            <tbody>
            <?php foreach ($monthStats as $m): ?>
            <tr>
                <td><?= $m['month'] ?></td>
                <td><?= $m['nb_sales'] ?></td>
                <td style="font-weight:600;color:var(--accent)"><?= number_format($m['revenue'], 2, ',', ' ') ?> DH</td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Top produits -->
    <div class="card">
        <div class="card-title" style="margin-bottom:14px">🏅 Mes top produits</div>
        <?php if (empty($topProducts)): ?>
            <p style="color:var(--text-3);font-size:13px">Aucune vente enregistrée.</p>
        <?php else:
            $maxSold = max(array_column($topProducts, 'total_sold'));
        ?>
        <?php foreach ($topProducts as $p): ?>
        <div class="bar-row">
            <div class="bar-label" title="<?= htmlspecialchars($p['name']) ?>"><?= htmlspecialchars($p['name']) ?></div>
            <div class="bar-wrap"><div class="bar-fill" style="width:<?= $maxSold ? round($p['total_sold']/$maxSold*100) : 0 ?>%"></div></div>
            <div class="bar-val"><?= $p['total_sold'] ?> unités</div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Dernières ventes -->
<div class="card">
    <div class="card-header">
        <span class="card-title">🧾 Dernières ventes</span>
        <a href="?page=sales_history" class="btn btn-ghost btn-sm">Voir tout</a>
    </div>
    <?php if (empty($recentSales)): ?>
        <p style="color:var(--text-3);font-size:13px">Aucune vente.</p>
    <?php else: ?>
    <div class="table-wrap">
    <table>
        <thead><tr><th>#</th><th>Date</th><th>Total TTC</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($recentSales, 0, 8) as $s): ?>
        <tr>
            <td>#<?= $s['id'] ?></td>
            <td style="color:var(--text-2)"><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
            <td><strong style="color:var(--accent)"><?= number_format($s['total_ttc'], 2, ',', ' ') ?> DH</strong></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
