<?php
// app/views/admin/product_form.php
// Fonctionne pour create ET edit : $product est défini si édition
$isEdit    = isset($product) && $product;
$pageTitle = $isEdit ? 'Modifier un produit' : 'Ajouter un produit';
$activeMenu = 'products';
require APP_PATH . '/views/shared/layout_header.php';

// Valeurs du formulaire : POST > données existantes > défaut vide
$v = [
    'name'            => $_POST['name']            ?? ($product['name']            ?? ''),
    'description'     => $_POST['description']     ?? ($product['description']     ?? ''),
    'buy_price'       => $_POST['buy_price']        ?? ($product['buy_price']       ?? ''),
    'sell_price'      => $_POST['sell_price']       ?? ($product['sell_price']      ?? ''),
    'quantity'        => $_POST['quantity']         ?? ($product['quantity']        ?? 0),
    'alert_threshold' => $_POST['alert_threshold']  ?? ($product['alert_threshold'] ?? 5),
    'category_id'     => $_POST['category_id']      ?? ($product['category_id']     ?? 0),
    'supplier_id'     => $_POST['supplier_id']      ?? ($product['supplier_id']     ?? 0),
];
?>

<div class="card" style="max-width:760px">
    <div class="card-header">
        <span class="card-title"><?= $pageTitle ?></span>
        <a href="?page=products" class="btn btn-ghost btn-sm">← Retour</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-grid">

            <div class="form-group full">
                <label for="name">Nom du produit *</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($v['name']) ?>" required>
            </div>

            <div class="form-group full">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3"><?= htmlspecialchars($v['description']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="buy_price">Prix d'achat (DH) *</label>
                <input type="number" id="buy_price" name="buy_price" step="0.01" min="0"
                       value="<?= htmlspecialchars($v['buy_price']) ?>" required>
            </div>

            <div class="form-group">
                <label for="sell_price">Prix de vente (DH) *</label>
                <input type="number" id="sell_price" name="sell_price" step="0.01" min="0.01"
                       value="<?= htmlspecialchars($v['sell_price']) ?>" required>
            </div>

            <div class="form-group">
                <label for="quantity">Quantité en stock</label>
                <input type="number" id="quantity" name="quantity" min="0"
                       value="<?= (int)$v['quantity'] ?>">
            </div>

            <div class="form-group">
                <label for="alert_threshold">Seuil d'alerte</label>
                <input type="number" id="alert_threshold" name="alert_threshold" min="0"
                       value="<?= (int)$v['alert_threshold'] ?>">
            </div>

            <div class="form-group">
                <label for="category_id">Catégorie</label>
                <select id="category_id" name="category_id">
                    <option value="0">— Aucune —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"
                            <?= $v['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="supplier_id">Fournisseur</label>
                <select id="supplier_id" name="supplier_id">
                    <option value="0">— Aucun —</option>
                    <?php foreach ($suppliers as $sup): ?>
                        <option value="<?= $sup['id'] ?>"
                            <?= $v['supplier_id'] == $sup['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sup['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>

        <div style="margin-top:24px; display:flex; gap:10px">
            <button type="submit" class="btn btn-primary">
                <?= $isEdit ? '💾 Enregistrer les modifications' : '➕ Créer le produit' ?>
            </button>
            <a href="?page=products" class="btn btn-ghost">Annuler</a>
        </div>
    </form>
</div>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
