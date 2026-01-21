<?php /** @var array<int, array<string, mixed>> $agencies */ ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Agences</h2>
    <a href="index.php?page=admin-agency-create" class="btn btn-primary btn-sm">Créer une agence</a>
</div>

<?php if (empty($agencies)): ?>
    <div class="alert alert-info">Aucune agence.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>#</th>
                <th>Ville</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($agencies as $a): ?>
                <tr>
                    <td><?= (int)$a['id'] ?></td>
                    <td><?= htmlspecialchars((string)($a['city'] ?? '')) ?></td>
                    <td class="text-end">
                        <a class="btn btn-outline-secondary btn-sm"
                           href="index.php?page=admin-agency-edit&id=<?= (int)$a['id'] ?>">
                            Modifier
                        </a>
                        <a class="btn btn-outline-danger btn-sm"
                           href="index.php?page=admin-agency-delete&id=<?= (int)$a['id'] ?>"
                           onclick="return confirm('Supprimer cette agence ?');">
                            Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
