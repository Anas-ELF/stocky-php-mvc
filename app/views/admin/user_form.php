<?php
// app/views/admin/user_form.php
$isEdit    = isset($user) && $user;
$pageTitle = $isEdit ? 'Modifier un utilisateur' : 'Ajouter un utilisateur';
$activeMenu = 'users';
require APP_PATH . '/views/shared/layout_header.php';

$v = [
    'name'  => $_POST['name']  ?? ($user['name']  ?? ''),
    'email' => $_POST['email'] ?? ($user['email'] ?? ''),
    'role'  => $_POST['role']  ?? ($user['role']  ?? 'vendor'),
];
?>

<div class="card" style="max-width:520px">
    <div class="card-header">
        <span class="card-title"><?= $pageTitle ?></span>
        <a href="?page=users" class="btn btn-ghost btn-sm">← Retour</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-grid" style="grid-template-columns:1fr">

            <div class="form-group">
                <label for="name">Nom complet *</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($v['name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($v['email']) ?>" required>
            </div>

            <div class="form-group">
                <label for="password">
                    Mot de passe <?= $isEdit ? '<span style="color:#94a3b8; font-weight:400">(laisser vide = inchangé)</span>' : '*' ?>
                </label>
                <input type="password" id="password" name="password"
                       <?= $isEdit ? '' : 'required' ?> placeholder="••••••••">
            </div>

            <div class="form-group">
                <label for="role">Rôle *</label>
                <select id="role" name="role">
                    <option value="vendor"   <?= $v['role'] === 'vendor'   ? 'selected' : '' ?>>Vendeur (Caissier)</option>
                    <option value="admin"    <?= $v['role'] === 'admin'    ? 'selected' : '' ?>>Administrateur</option>
                    <option value="supplier" <?= $v['role'] === 'supplier' ? 'selected' : '' ?>>Fournisseur</option>
                    <option value="client"   <?= $v['role'] === 'client'   ? 'selected' : '' ?>>Client</option>
                </select>
            </div>

        </div>

        <div style="margin-top:24px; display:flex; gap:10px">
            <button type="submit" class="btn btn-primary">
                <?= $isEdit ? '💾 Enregistrer' : '➕ Créer l\'utilisateur' ?>
            </button>
            <a href="?page=users" class="btn btn-ghost">Annuler</a>
        </div>
    </form>
</div>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
