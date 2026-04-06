<?php
// app/views/admin/dashboard.php
$pageTitle  = 'Tableau de bord';
$activeMenu = 'dashboard';
require APP_PATH . '/views/shared/layout_header.php';

$thisMonth = date('Y-m');
$monthRev  = 0;
foreach ($revenueByMonth as $m) {
    if ($m['month'] === $thisMonth) { $monthRev = $m['revenue']; break; }
}
$pendingOrders = count(array_filter($allOrders ?? [], fn($o) => $o['status'] === 'pending'));
?>

<style>
.kpi-grid   { display:grid; grid-template-columns:repeat(auto-fill,minmax(185px,1fr)); gap:14px; margin-bottom:22px; }
.kpi        { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:18px 20px; position:relative; overflow:hidden; }
.kpi::before{ content:''; position:absolute; top:0; left:0; right:0; height:3px; border-radius:var(--radius-lg) var(--radius-lg) 0 0; }
.kpi.green::before  {background:var(--success)} .kpi.blue::before   {background:var(--info)}
.kpi.amber::before  {background:var(--warning)} .kpi.red::before    {background:var(--danger)}
.kpi.purple::before {background:#8b5cf6}        .kpi.teal::before   {background:#0d9e6b}
.kpi-icon  { font-size:20px; margin-bottom:6px; }
.kpi-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--text-3); }
.kpi-value { font-size:24px; font-weight:700; margin-top:4px; line-height:1.1; }
.kpi.green .kpi-value{color:var(--success)} .kpi.blue .kpi-value{color:var(--info)}
.kpi.amber .kpi-value{color:var(--warning)} .kpi.red .kpi-value{color:var(--danger)}
.kpi.purple .kpi-value{color:#8b5cf6}       .kpi.teal .kpi-value{color:#0d9e6b}
.kpi-sub   { font-size:11px; color:var(--text-3); margin-top:4px; }

.dash-grid  { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:18px; }
.dash-grid3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:18px; margin-bottom:18px; }

.bar-row   { display:flex; align-items:center; gap:10px; padding:7px 0; border-bottom:1px solid var(--border); }
.bar-row:last-child { border-bottom:none; }
.bar-label { font-size:13px; color:var(--text); flex:1; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.bar-wrap  { width:100px; height:6px; background:var(--surface-2); border-radius:99px; overflow:hidden; }
.bar-fill  { height:100%; border-radius:99px; background:var(--accent); }
.bar-val   { font-size:12px; font-weight:600; color:var(--text-2); width:75px; text-align:right; flex-shrink:0; }

.status-dot { width:8px; height:8px; border-radius:50%; display:inline-block; margin-right:6px; }
.dot-pending  { background:var(--warning); }
.dot-confirm  { background:var(--info); }
.dot-deliver  { background:var(--success); }
.dot-cancel   { background:var(--danger); }

.today-banner {
    background:linear-gradient(135deg,#0f1923,#162130);
    border:1px solid rgba(255,255,255,.06);
    border-radius:var(--radius-lg); padding:18px 24px;
    display:flex; align-items:center; justify-content:space-between;
    margin-bottom:22px;
}
.tb-left h2 { font-size:16px; font-weight:600; color:#fff; margin-bottom:4px; }
.tb-left p  { font-size:12px; color:rgba(255,255,255,.35); }
.tb-stats   { display:flex; gap:24px; }
.tb-stat    { text-align:center; }
.tb-stat .v { font-size:22px; font-weight:700; color:var(--accent); }
.tb-stat .l { font-size:11px; color:rgba(255,255,255,.3); text-transform:uppercase; letter-spacing:.05em; }
</style>

<!-- TODAY BANNER -->
<div class="today-banner">
    <div class="tb-left">
        <h2>Bonjour, Administrateur 👋</h2>
        <p><?= date('l d F Y') ?></p>
    </div>
    <div class="tb-stats">
        <div class="tb-stat">
            <div class="v"><?= (int)($adminStats['today_sales'] ?? 0) ?></div>
            <div class="l">Ventes aujourd'hui</div>
        </div>
        <div class="tb-stat">
            <div class="v"><?= number_format($adminStats['today_revenue'] ?? 0, 0, ',', ' ') ?></div>
            <div class="l">DH aujourd'hui</div>
        </div>
        <div class="tb-stat">
            <div class="v"><?= (int)($adminStats['week_sales'] ?? 0) ?></div>
            <div class="l">Ventes ce mois</div>
        </div>
        <div class="tb-stat" style="border-left:1px solid rgba(255,255,255,.08);padding-left:24px">
            <div class="v" style="color:<?= $pendingOrders > 0 ? 'var(--warning)' : 'var(--accent)' ?>"><?= $pendingOrders ?></div>
            <div class="l">Commandes en attente</div>
        </div>
    </div>
</div>

<!-- KPI ROW -->
<div class="kpi-grid">
    <div class="kpi green">
        <div class="kpi-icon">💰</div>
        <div class="kpi-label">CA Total TTC</div>
        <div class="kpi-value"><?= number_format($totalRevenue, 0, ',', ' ') ?></div>
        <div class="kpi-sub">DH toutes périodes</div>
    </div>
    <div class="kpi blue">
        <div class="kpi-icon">🧾</div>
        <div class="kpi-label">Ventes caisse</div>
        <div class="kpi-value"><?= (int)($adminStats['total_sales'] ?? count($allSales)) ?></div>
        <div class="kpi-sub">transactions</div>
    </div>
    <div class="kpi teal">
        <div class="kpi-icon">📦</div>
        <div class="kpi-label">Commandes web</div>
        <div class="kpi-value"><?= count($allOrders ?? []) ?></div>
        <div class="kpi-sub"><?= $pendingOrders ?> en attente</div>
    </div>
    <div class="kpi amber">
        <div class="kpi-icon">📅</div>
        <div class="kpi-label">CA ce mois</div>
        <div class="kpi-value"><?= number_format($monthRev, 0, ',', ' ') ?></div>
        <div class="kpi-sub">DH TTC</div>
    </div>
    <div class="kpi purple">
        <div class="kpi-icon">📈</div>
        <div class="kpi-label">Panier moyen</div>
        <div class="kpi-value"><?= number_format($adminStats['avg_sale'] ?? 0, 0, ',', ' ') ?></div>
        <div class="kpi-sub">DH / vente</div>
    </div>
    <div class="kpi red">
        <div class="kpi-icon">⚠️</div>
        <div class="kpi-label">Alertes stock</div>
        <div class="kpi-value"><?= count($lowStock) ?></div>
        <div class="kpi-sub">produits sous seuil</div>
    </div>
</div>

<!-- ROW 2 : Top produits + Top vendeurs -->
<div class="dash-grid">
    <div class="card">
        <div class="card-header" style="margin-bottom:14px">
            <span class="card-title">🏅 Top produits vendus</span>
        </div>
        <?php if (empty($topProducts)): ?>
            <p style="color:var(--text-3);font-size:13px">Aucune vente.</p>
        <?php else:
            $maxSold = max(array_column($topProducts, 'total_sold'));
        ?>
        <?php foreach ($topProducts as $p): ?>
        <div class="bar-row">
            <div class="bar-label"><?= htmlspecialchars($p['name']) ?></div>
            <div class="bar-wrap"><div class="bar-fill" style="width:<?= $maxSold?round($p['total_sold']/$maxSold*100):0 ?>%"></div></div>
            <div class="bar-val"><?= $p['total_sold'] ?> unités</div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header" style="margin-bottom:14px">
            <span class="card-title">👤 Meilleurs vendeurs</span>
        </div>
        <?php if (empty($topVendors)): ?>
            <p style="color:var(--text-3);font-size:13px">Aucune vente.</p>
        <?php else:
            $maxRev = max(array_column($topVendors, 'revenue'));
        ?>
        <?php foreach ($topVendors as $v): ?>
        <div class="bar-row">
            <div class="bar-label"><?= htmlspecialchars($v['name']) ?></div>
            <div class="bar-wrap"><div class="bar-fill" style="width:<?= $maxRev?round($v['revenue']/$maxRev*100):0 ?>%;background:var(--info)"></div></div>
            <div class="bar-val"><?= number_format($v['revenue'],0,',',' ') ?> DH</div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ROW 3 : Alertes stock + Commandes récentes + Ventes récentes -->
<div class="dash-grid">

    <!-- Alertes stock -->
    <div class="card">
        <div class="card-header" style="margin-bottom:14px">
            <span class="card-title">⚠️ Alertes stock</span>
            <a href="?page=products" class="btn btn-ghost btn-sm">Gérer</a>
        </div>
        <?php if (empty($lowStock)): ?>
            <p style="color:var(--text-3);font-size:13px">✅ Tous les stocks sont OK.</p>
        <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Produit</th><th>Stock</th><th>Seuil</th><th>État</th></tr></thead>
            <tbody>
            <?php foreach ($lowStock as $p): ?>
            <tr>
                <td style="font-weight:500"><?= htmlspecialchars($p['name']) ?></td>
                <td class="<?= $p['quantity']==0?'stock-danger':'stock-warning' ?>"><?= $p['quantity'] ?></td>
                <td style="color:var(--text-3)"><?= $p['alert_threshold'] ?></td>
                <td><?php if($p['quantity']==0): ?>
                    <span class="badge badge-red">Rupture</span>
                <?php else: ?>
                    <span class="badge badge-amber">Faible</span>
                <?php endif; ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </div>

    <!-- Commandes web récentes -->
    <div class="card">
        <div class="card-header" style="margin-bottom:14px">
            <span class="card-title">📦 Commandes web récentes</span>
            <a href="?page=admin_orders" class="btn btn-ghost btn-sm">Tout voir</a>
        </div>
        <?php if (empty($allOrders)): ?>
            <p style="color:var(--text-3);font-size:13px">Aucune commande en ligne.</p>
        <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>#</th><th>Client</th><th>Total</th><th>Statut</th></tr></thead>
            <tbody>
            <?php
            $statusBadge = ['pending'=>'badge-amber','confirmed'=>'badge-blue','shipped'=>'badge-blue','delivered'=>'badge-green','cancelled'=>'badge-red'];
            $statusName  = ['pending'=>'En attente','confirmed'=>'Confirmée','shipped'=>'Expédiée','delivered'=>'Livrée','cancelled'=>'Annulée'];
            foreach (array_slice($allOrders, 0, 6) as $o):
            ?>
            <tr>
                <td>#<?= $o['id'] ?></td>
                <td style="font-size:13px"><?= htmlspecialchars($o['client_name']) ?></td>
                <td style="font-weight:600;color:var(--accent)"><?= number_format($o['total_ttc'],2,',',' ') ?> DH</td>
                <td><span class="badge <?= $statusBadge[$o['status']]??'badge-gray' ?>"><?= $statusName[$o['status']]??$o['status'] ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </div>
</div>

<!-- Dernières ventes caisse -->
<div class="card">
    <div class="card-header" style="margin-bottom:14px">
        <span class="card-title">🧾 Dernières ventes caisse</span>
        <a href="?page=sales_history" class="btn btn-ghost btn-sm">Tout voir</a>
    </div>
    <?php if (empty($allSales)): ?>
        <p style="color:var(--text-3);font-size:13px">Aucune vente enregistrée.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>#</th><th>Vendeur</th><th>Total TTC</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($allSales, 0, 8) as $sale): ?>
        <tr>
            <td><strong>#<?= $sale['id'] ?></strong></td>
            <td><?= htmlspecialchars($sale['vendor_name']) ?></td>
            <td><strong style="color:var(--accent)"><?= number_format($sale['total_ttc'],2,',',' ') ?> DH</strong></td>
            <td style="color:var(--text-2);font-size:13px"><?= date('d/m/Y H:i', strtotime($sale['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</div>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
