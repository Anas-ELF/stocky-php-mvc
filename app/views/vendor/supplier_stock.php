<?php
// app/views/vendor/supplier_stock.php
$pageTitle  = 'Mon espace fournisseur';
$activeMenu = 'supplier_stock';
require APP_PATH . '/views/shared/layout_header.php';

$user = User::currentUser();

// Calculs résumés
$totalProducts = (int)($stats['total_products'] ?? 0);
$totalUnits    = (int)($stats['total_units']    ?? 0);
$stockValue    = (float)($stats['stock_value']  ?? 0);
$outOfStock    = (int)($stats['out_of_stock']   ?? 0);
$lowStock      = (int)($stats['low_stock']      ?? 0);
$healthyStock  = (int)($stats['healthy_stock']  ?? 0);

$totalRevenue  = array_sum(array_column($products ?? [], 'revenue'));
$totalSold     = array_sum(array_column($products ?? [], 'total_sold'));
?>

<style>
/* ── KPI CARDS ── */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 14px;
    margin-bottom: 22px;
}
.kpi-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 18px 20px;
    display: flex; flex-direction: column; gap: 6px;
    position: relative; overflow: hidden;
}
.kpi-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 3px;
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
}
.kpi-card.green::before  { background: var(--success); }
.kpi-card.blue::before   { background: var(--info); }
.kpi-card.amber::before  { background: var(--warning); }
.kpi-card.red::before    { background: var(--danger); }
.kpi-card.teal::before   { background: #0d9e6b; }
.kpi-card.purple::before { background: #8b5cf6; }

.kpi-icon { font-size: 20px; margin-bottom: 2px; }
.kpi-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: var(--text-3); }
.kpi-value { font-size: 22px; font-weight: 700; color: var(--text); line-height: 1.1; }
.kpi-card.green  .kpi-value { color: var(--success); }
.kpi-card.blue   .kpi-value { color: var(--info); }
.kpi-card.amber  .kpi-value { color: var(--warning); }
.kpi-card.red    .kpi-value { color: var(--danger); }
.kpi-card.teal   .kpi-value { color: #0d9e6b; }
.kpi-card.purple .kpi-value { color: #8b5cf6; }
.kpi-sub { font-size: 11px; color: var(--text-3); margin-top: 2px; }

/* ── WELCOME BANNER ── */
.welcome-banner {
    background: linear-gradient(135deg, #0f1923 0%, #162130 100%);
    border-radius: var(--radius-lg);
    padding: 22px 26px;
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 22px;
    border: 1px solid rgba(255,255,255,.06);
    position: relative; overflow: hidden;
}
.welcome-banner::before {
    content: '';
    position: absolute; width: 300px; height: 300px; border-radius: 50%;
    background: radial-gradient(circle, rgba(16,185,129,.15) 0%, transparent 70%);
    top: -100px; right: -60px; pointer-events: none;
}
.wb-left { position: relative; z-index: 1; }
.wb-greeting { font-size: 13px; color: rgba(255,255,255,.4); margin-bottom: 4px; }
.wb-name { font-size: 20px; font-weight: 700; color: #fff; margin-bottom: 6px; }
.wb-date { font-size: 12px; color: rgba(255,255,255,.3); }
.wb-right { display: flex; gap: 10px; position: relative; z-index: 1; }
.wb-pill {
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 99px; padding: 6px 14px;
    font-size: 12px; font-weight: 500;
    display: flex; align-items: center; gap: 6px;
}
.wb-pill.ok    { color: #6ee7b7; border-color: rgba(16,185,129,.3); background: rgba(16,185,129,.1); }
.wb-pill.warn  { color: #fbbf24; border-color: rgba(245,158,11,.3); background: rgba(245,158,11,.1); }
.wb-pill.alert { color: #f87171; border-color: rgba(239,68,68,.3);  background: rgba(239,68,68,.1); }

/* ── TABLE ENRICHIE ── */
.product-table-wrap {
    background: var(--surface);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    overflow: hidden;
}
.pt-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
}
.pt-title { font-size: 14px; font-weight: 600; color: var(--text); }
.pt-search {
    padding: 7px 12px; border: 1.5px solid var(--border);
    border-radius: var(--radius); font-size: 13px; font-family: inherit;
    background: var(--surface-2); color: var(--text); outline: none;
    transition: border-color .15s; width: 200px;
}
.pt-search:focus { border-color: var(--accent); }

table { width: 100%; border-collapse: collapse; }
thead { background: var(--surface-2); }
th {
    padding: 10px 16px; text-align: left;
    font-size: 11px; font-weight: 600; text-transform: uppercase;
    letter-spacing: .06em; color: var(--text-3);
    border-bottom: 1px solid var(--border);
}
td { padding: 13px 16px; font-size: 13.5px; border-bottom: 1px solid var(--border); vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tbody tr { transition: background .1s; }
tbody tr:hover { background: var(--surface-2); }

/* Progress bar stock */
.stock-bar-wrap { display: flex; align-items: center; gap: 8px; }
.stock-bar-bg {
    flex: 1; height: 6px; background: #f1f5f9;
    border-radius: 99px; overflow: hidden; min-width: 60px;
}
.stock-bar-fill { height: 100%; border-radius: 99px; transition: width .3s; }
.stock-bar-fill.ok   { background: var(--success); }
.stock-bar-fill.low  { background: var(--warning); }
.stock-bar-fill.out  { background: var(--danger); }
.stock-num { font-size: 13px; font-weight: 600; width: 28px; text-align: right; flex-shrink: 0; }
.stock-num.ok  { color: var(--success); }
.stock-num.low { color: var(--warning); }
.stock-num.out { color: var(--danger); }

/* Ventes mini spark */
.sold-cell { display: flex; align-items: center; gap: 8px; }
.sold-num { font-size: 13px; font-weight: 600; color: var(--text); }
.sold-rev { font-size: 11px; color: var(--text-3); }

.empty-state {
    text-align: center; padding: 60px 20px;
    color: var(--text-3); font-size: 14px;
}
.empty-icon { font-size: 40px; margin-bottom: 12px; opacity: .4; }
</style>

<!-- ── BANDEAU DE BIENVENUE ── -->
<div class="welcome-banner">
    <div class="wb-left">
        <div class="wb-greeting">Bonjour 👋</div>
        <div class="wb-name"><?= htmlspecialchars($user['name'] ?? 'Fournisseur') ?></div>
        <div class="wb-date"><?= strftime('%A %d %B %Y') ?: date('d/m/Y') ?></div>
    </div>
    <div class="wb-right">
        <?php if ($healthyStock > 0): ?>
        <div class="wb-pill ok">✓ <?= $healthyStock ?> produit<?= $healthyStock > 1 ? 's' : '' ?> OK</div>
        <?php endif; ?>
        <?php if ($lowStock > 0): ?>
        <div class="wb-pill warn">⚠ <?= $lowStock ?> stock<?= $lowStock > 1 ? 's' : '' ?> faible<?= $lowStock > 1 ? 's' : '' ?></div>
        <?php endif; ?>
        <?php if ($outOfStock > 0): ?>
        <div class="wb-pill alert">✗ <?= $outOfStock ?> rupture<?= $outOfStock > 1 ? 's' : '' ?></div>
        <?php endif; ?>
    </div>
</div>

<!-- ── KPI CARDS ── -->
<div class="kpi-grid">
    <div class="kpi-card teal">
        <div class="kpi-icon">📦</div>
        <div class="kpi-label">Mes produits</div>
        <div class="kpi-value"><?= $totalProducts ?></div>
        <div class="kpi-sub">références actives</div>
    </div>
    <div class="kpi-card blue">
        <div class="kpi-icon">🗃️</div>
        <div class="kpi-label">Unités en stock</div>
        <div class="kpi-value"><?= number_format($totalUnits, 0, ',', ' ') ?></div>
        <div class="kpi-sub">toutes références</div>
    </div>
    <div class="kpi-card purple">
        <div class="kpi-icon">💰</div>
        <div class="kpi-label">Valeur du stock</div>
        <div class="kpi-value"><?= number_format($stockValue, 0, ',', ' ') ?></div>
        <div class="kpi-sub">DH (prix d'achat)</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-icon">🛒</div>
        <div class="kpi-label">Unités vendues</div>
        <div class="kpi-value"><?= number_format($totalSold, 0, ',', ' ') ?></div>
        <div class="kpi-sub">toutes périodes</div>
    </div>
    <div class="kpi-card amber">
        <div class="kpi-icon">⚠️</div>
        <div class="kpi-label">Stocks faibles</div>
        <div class="kpi-value"><?= $lowStock ?></div>
        <div class="kpi-sub">sous le seuil d'alerte</div>
    </div>
    <div class="kpi-card red">
        <div class="kpi-icon">🚫</div>
        <div class="kpi-label">Ruptures</div>
        <div class="kpi-value"><?= $outOfStock ?></div>
        <div class="kpi-sub">produits épuisés</div>
    </div>
</div>

<!-- ── TABLE PRODUITS ── -->
<div class="product-table-wrap">
    <div class="pt-header">
        <span class="pt-title">📋 Mes produits & performances</span>
        <input type="text" class="pt-search" id="tableSearch" placeholder="🔍 Filtrer...">
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <p>Aucun produit associé à votre compte fournisseur.</p>
        </div>
    <?php else: ?>
    <table id="productTable">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Catégorie</th>
                <th>Stock actuel</th>
                <th>Vendues</th>
                <th>CA généré</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p):
            $qty       = (int)$p['quantity'];
            $threshold = (int)$p['alert_threshold'];
            $sold      = (int)$p['total_sold'];
            $revenue   = (float)$p['revenue'];

            if ($qty === 0) {
                $statusClass = 'badge-red';
                $statusLabel = 'Rupture';
                $barClass    = 'out';
            } elseif ($qty <= $threshold) {
                $statusClass = 'badge-amber';
                $statusLabel = 'Stock faible';
                $barClass    = 'low';
            } else {
                $statusClass = 'badge-green';
                $statusLabel = 'Stock OK';
                $barClass    = 'ok';
            }

            // Barre de stock : % par rapport au max connu (qty + vendues)
            $maxKnown  = $qty + $sold;
            $barWidth  = $maxKnown > 0 ? min(100, round($qty / $maxKnown * 100)) : 0;
        ?>
            <tr>
                <td>
                    <strong style="color:var(--text)"><?= htmlspecialchars($p['name']) ?></strong>
                    <div style="font-size:11px;color:var(--text-3);margin-top:2px"><?= number_format($p['sell_price'], 2, ',', ' ') ?> DH / unité</div>
                </td>
                <td>
                    <span class="badge badge-gray"><?= htmlspecialchars($p['category_name'] ?? '—') ?></span>
                </td>
                <td>
                    <div class="stock-bar-wrap">
                        <div class="stock-bar-bg">
                            <div class="stock-bar-fill <?= $barClass ?>" style="width:<?= $barWidth ?>%"></div>
                        </div>
                        <span class="stock-num <?= $barClass ?>"><?= $qty ?></span>
                    </div>
                    <div style="font-size:10px;color:var(--text-3);margin-top:3px">seuil : <?= $threshold ?></div>
                </td>
                <td>
                    <div class="sold-cell">
                        <span class="sold-num"><?= $sold ?></span>
                        <span class="sold-rev">unités</span>
                    </div>
                </td>
                <td>
                    <span style="font-weight:600;color:var(--text)"><?= number_format($revenue, 2, ',', ' ') ?> DH</span>
                </td>
                <td>
                    <span class="badge <?= $statusClass ?>"><?= $statusLabel ?></span>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<script>
// Filtre recherche instantanée
document.getElementById('tableSearch')?.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#productTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
