<h2>Liste des agences</h2>
<a href="index.php?page=admin_save_agency" class="btn btn-success mb-3">Ajouter une agence</a>
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($agences as $agence): ?>
        <tr>
            <td><?= $agence['id'] ?></td>
            <td><?= htmlspecialchars($agence['nom']) ?></td>
            <td>
                <a href="index.php?page=admin_save_agency&id=<?= $agence['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                <a href="index.php?page=admin_delete_agency&id=<?= $agence['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette agence ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>