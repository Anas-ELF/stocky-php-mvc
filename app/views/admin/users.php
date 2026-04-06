<?php
// app/views/admin/users.php
$pageTitle  = 'Gestion des utilisateurs';
$activeMenu = 'users';
require APP_PATH . '/views/shared/layout_header.php';
?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✅ Utilisateur enregistré.</div>
<?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-warning">🗑️ Utilisateur supprimé.</div>
<?php elseif (isset($_GET['error']) && $_GET['error'] === 'self'): ?>
    <div class="alert alert-danger">❌ Vous ne pouvez pas supprimer votre propre compte.</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title">👥 Utilisateurs</span>
        <a href="?page=user_create" class="btn btn-primary btn-sm">+ Ajouter</a>
    </div>

    <div class="table-wrap"><table>
        <thead>
            <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Créé le</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <?php
            $badge = match($u['role']) {
                'admin'    => 'badge-red',
                'vendor'   => 'badge-blue',
                'supplier' => 'badge-green',
                default    => 'badge-gray',
            };
            $roleLabel = match($u['role']) {
                'admin'    => 'Administrateur',
                'vendor'   => 'Vendeur',
                'supplier' => 'Fournisseur',
                default    => $u['role'],
            };
            ?>
            <tr>
                <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="badge <?= $badge ?>"><?= $roleLabel ?></span></td>
                <td style="color:#64748b; font-size:13px">
                    <?= date('d/m/Y', strtotime($u['created_at'])) ?>
                </td>
                <td style="display:flex; gap:6px;">
                    <a href="?page=user_edit&id=<?= $u['id'] ?>" class="btn btn-ghost btn-sm">✏️ Modifier</a>
                    <?php if ($u['id'] !== (int)User::currentUser()['id']): ?>
                        <a href="?page=user_delete&id=<?= $u['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Supprimer cet utilisateur ?')">🗑️</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</div>

<?php require APP_PATH . '/views/shared/layout_footer.php'; ?>
