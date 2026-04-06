<?php
// app/views/vendor/sales_history.php
$pageTitle  = 'Historique des ventes';
$activeMenu = 'sales';
require APP_PATH . '/views/shared/layout_header.php';
$isAdmin = User::hasRole('admin');
?>

<div class="card">
    <div class="card-header">
        <span class="card-title">🧾 <?= $isAdmin ? 'Toutes les ventes' : 'Mes ventes' ?></span>
    </div>

    <?php if (empty($sales)): ?>
        <p style="color:#64748b; font-size:14px; padding:16px 0">Aucune vente enregistrée.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
        <thead>
            <tr>
                <th>#</th>
                <?php if ($isAdmin): ?><th>Vendeur</th><?php endif; ?>
                <th>Total TTC</th>
                <th>Date</th>
                <th>Détails</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($sales as $sale): ?>
            <tr>
                <td><strong>#<?= $sale['id'] ?></strong></td>
                <?php if ($isAdmin): ?>
                    <td><?= htmlspecialchars($sale['vendor_name']) ?></td>
                <?php endif; ?>
                <td><strong><?= number_format($sale['total_ttc'], 2, ',', ' ') ?> DH</strong></td>
                <td style="color:#64748b; font-size:13px">
                    <?= date('d/m/Y H:i', strtotime($sale['created_at'])) ?>
                </td>
                <td>
                    <button class="btn btn-ghost btn-sm" onclick="showDetail(<?= $sale['id'] ?>)">
                        👁️ Voir
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</div>

<!-- Modal détails -->
<div id="modal-overlay" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-head">
            <strong id="modal-title">Détails de la vente</strong>
            <button onclick="closeModal()" class="modal-close">×</button>
        </div>
        <div class="modal-body" id="modal-body">
            <p style="color:#94a3b8">Chargement…</p>
        </div>
    </div>
</div>

<script>
const BASE_URL = document.querySelector('meta[name="base-url"]')?.content || window.location.origin;

async function showDetail(saleId) {
    document.getElementById('modal-title').textContent = 'Vente #' + saleId;
    document.getElementById('modal-body').innerHTML = '<p style="color:#94a3b8">Chargement…</p>';
    document.getElementById('modal-overlay').classList.add('open');

    const res  = await fetch(`${BASE_URL}/index.php?page=sale_detail&id=${saleId}`);
    const items = await res.json();

    if (!items.length) {
        document.getElementById('modal-body').innerHTML = '<p>Aucun article.</p>';
        return;
    }

    let total = 0;
    let html = '<table style="width:100%; border-collapse:collapse; font-size:14px">'
             + '<thead><tr style="background:#f1f5f9"><th style="padding:8px;text-align:left">Produit</th>'
             + '<th style="padding:8px;text-align:right">Qté</th>'
             + '<th style="padding:8px;text-align:right">PU</th>'
             + '<th style="padding:8px;text-align:right">Sous-total</th></tr></thead><tbody>';

    items.forEach(i => {
        const sub = i.quantity * i.unit_price;
        total += sub;
        html += `<tr style="border-bottom:1px solid #e2e8f0">
            <td style="padding:8px">${escHtml(i.product_name)}</td>
            <td style="padding:8px;text-align:right">${i.quantity}</td>
            <td style="padding:8px;text-align:right">${fmt(i.unit_price)} DH</td>
            <td style="padding:8px;text-align:right;font-weight:600">${fmt(sub)} DH</td>
        </tr>`;
    });

    const ttc = total * (1 + <?= TAX_RATE ?>);
    html += `</tbody><tfoot>
        <tr><td colspan="3" style="padding:10px 8px; font-weight:700">Total TTC</td>
            <td style="padding:10px 8px; text-align:right; font-weight:700; color:#2563eb">${fmt(ttc)} DH</td>
        </tr></tfoot></table></div>`;

    document.getElementById('modal-body').innerHTML = html;
}

function closeModal() {
    document.getElementById('modal-overlay').classList.remove('open');
}

document.getElementById('modal-overlay').addEventListener('click', e => {
    if (e.target.id === 'modal-overlay') closeModal();
});

function fmt(n)    { return parseFloat(n).toFixed(2).replace('.', ','); }
function escHtml(s){ const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
</script>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
