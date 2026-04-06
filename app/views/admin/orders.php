<?php
// app/views/admin/orders.php
$pageTitle  = 'Commandes clients';
$activeMenu = 'orders';
require APP_PATH . '/views/shared/layout_header.php';

$statusLabels = [
    'pending'   => ['label' => 'En attente',  'class' => 'badge-amber'],
    'confirmed' => ['label' => 'Confirmée',   'class' => 'badge-blue'],
    'shipped'   => ['label' => 'Expédiée',    'class' => 'badge-blue'],
    'delivered' => ['label' => 'Livrée',      'class' => 'badge-green'],
    'cancelled' => ['label' => 'Annulée',     'class' => 'badge-red'],
];
$statusOptions = ['pending','confirmed','shipped','delivered','cancelled'];
$totalOrders   = count($orders);
$totalRevenue  = array_sum(array_column($orders, 'total_ttc'));
$pending       = count(array_filter($orders, fn($o) => $o['status'] === 'pending'));
?>
<style>
.kpi-row { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:22px; }
.kpi { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:18px 20px; }
.kpi-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--text-3); }
.kpi-value { font-size:24px; font-weight:700; margin-top:6px; }
.status-form { display:flex; align-items:center; gap:6px; }
.status-select { padding:4px 8px; border:1.5px solid var(--border); border-radius:6px; font-size:12px; font-family:inherit; background:var(--surface); outline:none; cursor:pointer; }
.status-select:focus { border-color:var(--accent); }
.apply-btn { padding:4px 10px; background:var(--accent); color:#fff; border:none; border-radius:6px; font-size:12px; font-family:inherit; cursor:pointer; transition:background .15s; }
.apply-btn:hover { background:var(--accent-d); }
</style>

<!-- KPI -->
<div class="kpi-row">
    <div class="kpi">
        <div class="kpi-label">Total commandes</div>
        <div class="kpi-value" style="color:var(--info)"><?= $totalOrders ?></div>
    </div>
    <div class="kpi">
        <div class="kpi-label">CA commandes</div>
        <div class="kpi-value" style="color:var(--success)"><?= number_format($totalRevenue,0,',',' ') ?> DH</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">En attente</div>
        <div class="kpi-value" style="color:var(--warning)"><?= $pending ?></div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Livrées</div>
        <div class="kpi-value" style="color:var(--success)"><?= count(array_filter($orders, fn($o) => $o['status']==='delivered')) ?></div>
    </div>
</div>

<?php if (!empty($_GET['updated'])): ?>
    <div class="alert alert-success" style="margin-bottom:16px">✅ Statut mis à jour.</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title">📦 Commandes en ligne</span>
        <span style="font-size:13px;color:var(--text-3)"><?= $totalOrders ?> commande<?= $totalOrders > 1 ? 's' : '' ?></span>
    </div>

    <?php if (empty($orders)): ?>
        <p style="color:var(--text-3);font-size:14px;padding:20px 0">Aucune commande pour le moment.</p>
    <?php else: ?>
    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>#</th><th>Client</th><th>Date</th><th>Articles</th>
                <th>Total TTC</th><th>Statut</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o):
            $s = $statusLabels[$o['status']] ?? ['label'=>$o['status'],'class'=>'badge-gray'];
        ?>
        <tr>
            <td><strong>#<?= $o['id'] ?></strong></td>
            <td>
                <div style="font-weight:500"><?= htmlspecialchars($o['client_name']) ?></div>
                <div style="font-size:11px;color:var(--text-3)"><?= htmlspecialchars($o['client_email']) ?></div>
            </td>
            <td style="color:var(--text-2);font-size:13px"><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
            <td style="text-align:center"><?= $o['nb_items'] ?></td>
            <td><strong style="color:var(--accent)"><?= number_format($o['total_ttc'],2,',',' ') ?> DH</strong></td>
            <td><span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span></td>
            <td>
                <form method="POST" action="?page=order_status" class="status-form">
                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                    <select name="status" class="status-select">
                        <?php foreach ($statusOptions as $opt): ?>
                        <option value="<?= $opt ?>" <?= $o['status']===$opt?'selected':'' ?>>
                            <?= $statusLabels[$opt]['label'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="apply-btn">✓</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
