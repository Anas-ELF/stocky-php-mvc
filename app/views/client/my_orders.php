<?php
// app/views/client/my_orders.php
$pageTitle  = 'Mes commandes';
$activeMenu = 'my_orders';
require APP_PATH . '/views/shared/layout_header.php';

$statusLabels = [
    'pending'   => ['label' => 'En attente',  'class' => 'badge-amber'],
    'confirmed' => ['label' => 'Confirmée',   'class' => 'badge-blue'],
    'shipped'   => ['label' => 'Expédiée',    'class' => 'badge-blue'],
    'delivered' => ['label' => 'Livrée',      'class' => 'badge-green'],
    'cancelled' => ['label' => 'Annulée',     'class' => 'badge-red'],
];
?>
<style>
.kpi-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:14px; margin-bottom:22px; }
.kpi-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:18px 20px; position:relative; overflow:hidden; }
.kpi-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; border-radius:var(--radius-lg) var(--radius-lg) 0 0; }
.kpi-card.green::before{background:var(--success)} .kpi-card.blue::before{background:var(--info)}
.kpi-card.amber::before{background:var(--warning)} .kpi-card.purple::before{background:#8b5cf6}
.kpi-icon  { font-size:20px; margin-bottom:6px; }
.kpi-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--text-3); }
.kpi-value { font-size:22px; font-weight:700; margin-top:4px; }
.kpi-card.green .kpi-value{color:var(--success)} .kpi-card.blue .kpi-value{color:var(--info)}
.kpi-card.amber .kpi-value{color:var(--warning)} .kpi-card.purple .kpi-value{color:#8b5cf6}

.timeline { display:flex; flex-direction:column; gap:12px; }
.order-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); overflow:hidden; transition:box-shadow .15s; }
.order-card:hover { box-shadow:var(--shadow); }
.order-head { display:flex; align-items:center; gap:12px; padding:14px 18px; cursor:pointer; }
.order-id   { font-size:13px; font-weight:700; color:var(--text); }
.order-date { font-size:12px; color:var(--text-3); flex:1; }
.order-ttc  { font-size:14px; font-weight:700; color:var(--accent); }
.order-body { display:none; padding:14px 18px; border-top:1px solid var(--border); background:var(--surface-2); }
.order-body.open { display:block; }
.order-item-row { display:flex; justify-content:space-between; align-items:center; font-size:13px; padding:5px 0; border-bottom:1px solid var(--border); }
.order-item-row:last-child { border-bottom:none; }
</style>

<!-- KPI -->
<div class="kpi-grid">
    <div class="kpi-card blue">
        <div class="kpi-icon">📦</div>
        <div class="kpi-label">Commandes</div>
        <div class="kpi-value"><?= $stats['total_orders'] ?? 0 ?></div>
    </div>
    <div class="kpi-card purple">
        <div class="kpi-icon">💳</div>
        <div class="kpi-label">Total dépensé</div>
        <div class="kpi-value"><?= number_format($stats['total_spent'] ?? 0, 0, ',', ' ') ?> DH</div>
    </div>
    <div class="kpi-card amber">
        <div class="kpi-icon">⏳</div>
        <div class="kpi-label">En attente</div>
        <div class="kpi-value"><?= $stats['pending'] ?? 0 ?></div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-icon">✅</div>
        <div class="kpi-label">Livrées</div>
        <div class="kpi-value"><?= $stats['delivered'] ?? 0 ?></div>
    </div>
</div>

<!-- Liste commandes -->
<div class="card">
    <div class="card-header">
        <span class="card-title">📋 Historique de mes commandes</span>
        <a href="?page=shop" class="btn btn-success btn-sm">🛍️ Nouvelle commande</a>
    </div>

    <?php if (empty($orders)): ?>
        <div style="text-align:center;padding:48px;color:var(--text-3)">
            <div style="font-size:40px;margin-bottom:12px;opacity:.3">🛒</div>
            <p>Vous n'avez pas encore passé de commande.</p>
            <a href="?page=shop" class="btn btn-success" style="margin-top:16px;display:inline-flex">Commencer mes achats</a>
        </div>
    <?php else: ?>
    <div class="timeline">
    <?php foreach ($orders as $o):
        $s = $statusLabels[$o['status']] ?? ['label' => $o['status'], 'class' => 'badge-gray'];
    ?>
        <div class="order-card">
            <div class="order-head" onclick="toggleOrder(<?= $o['id'] ?>)">
                <div>
                    <div class="order-id">Commande #<?= $o['id'] ?></div>
                    <div class="order-date"><?= date('d/m/Y à H:i', strtotime($o['created_at'])) ?></div>
                </div>
                <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
                <div class="order-ttc"><?= number_format($o['total_ttc'], 2, ',', ' ') ?> DH</div>
                <span style="color:var(--text-3);font-size:18px" id="arrow-<?= $o['id'] ?>">›</span>
            </div>
            <div class="order-body" id="body-<?= $o['id'] ?>">
                <div style="font-size:12px;color:var(--text-3);margin-bottom:10px">Chargement…</div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script>
const BASE_URL = document.querySelector('meta[name="base-url"]')?.content || window.location.origin;
async function toggleOrder(id) {
    const body  = document.getElementById(`body-${id}`);
    const arrow = document.getElementById(`arrow-${id}`);
    if (body.classList.toggle('open')) {
        arrow.textContent = '⌄';
        if (body.dataset.loaded) return;
        body.dataset.loaded = '1';
        const res   = await fetch(`${BASE_URL}/index.php?page=order_detail&id=${id}`);
        const items = await res.json();
        body.innerHTML = items.map(i => `
            <div class="order-item-row">
                <span>${i.product_name}</span>
                <span style="color:var(--text-3)">×${i.quantity}</span>
                <span style="font-weight:600">${parseFloat(i.unit_price * i.quantity).toFixed(2).replace('.',',')} DH</span>
            </div>
        `).join('') || '<p style="color:var(--text-3);font-size:13px">Aucun article.</p>';
    } else { arrow.textContent = '›'; }
}
</script>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
