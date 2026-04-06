<?php
// app/views/admin/products.php
$pageTitle  = 'Produits & Stock';
$activeMenu = 'products';
require APP_PATH . '/views/shared/layout_header.php';
?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✅ Produit enregistré avec succès.</div>
<?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-warning">🗑️ Produit supprimé.</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title">📦 Catalogue produits</span>
        <a href="?page=product_create" class="btn btn-primary btn-sm">+ Ajouter un produit</a>
    </div>

    <!-- Filtres -->
    <form method="GET" action="">
        <input type="hidden" name="page" value="products">
        <div class="filters-bar">
            <input type="text" name="search" placeholder="Rechercher un produit..."
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <select name="category_id">
                <option value="0">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($_GET['category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="supplier_id">
                <option value="0">Tous les fournisseurs</option>
                <?php foreach ($suppliers as $sup): ?>
                    <option value="<?= $sup['id'] ?>" <?= ($_GET['supplier_id'] ?? 0) == $sup['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sup['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-ghost btn-sm">Filtrer</button>
            <a href="?page=products" class="btn btn-ghost btn-sm">Réinitialiser</a>
        </div>
    </form>

    <!-- Tableau -->
    <?php if (empty($products)): ?>
        <p style="color:#64748b; padding:20px 0; font-size:14px">Aucun produit trouvé.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Fournisseur</th>
                <th>Prix achat</th>
                <th>Prix vente</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <?php
            // Détermine la classe CSS du stock
            if ($p['quantity'] == 0) {
                $stockClass = 'stock-danger';
                $stockBadge = 'badge-red';
            } elseif ($p['quantity'] <= $p['alert_threshold']) {
                $stockClass = 'stock-warning';
                $stockBadge = 'badge-amber';
            } else {
                $stockClass = 'stock-ok';
                $stockBadge = 'badge-green';
            }
            ?>
            <tr>
                <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                <td>
                    <?php if ($p['category_name']): ?>
                        <span class="badge badge-blue"><?= htmlspecialchars($p['category_name']) ?></span>
                    <?php else: ?>
                        <span style="color:#94a3b8">—</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['supplier_name'] ?? '—') ?></td>
                <td><?= number_format($p['buy_price'],  2, ',', ' ') ?> DH</td>
                <td><?= number_format($p['sell_price'], 2, ',', ' ') ?> DH</td>
                <td>
                    <span class="badge <?= $stockBadge ?>">
                        <?= $p['quantity'] ?> / seuil <?= $p['alert_threshold'] ?>
                    </span>
                </td>
                <td style="display:flex; gap:6px;">
                    <a href="?page=product_edit&id=<?= $p['id'] ?>" class="btn btn-ghost btn-sm">✏️ Modifier</a>
                    <a href="?page=product_delete&id=<?= $p['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Supprimer ce produit ?')">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</div>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
