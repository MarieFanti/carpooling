<h2>Liste des trajets</h2>
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Départ</th>
        <th>Arrivée</th>
        <th>Date départ</th>
        <th>Date arrivée</th>
        <th>Places dispo</th>
        <th>Contact</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($trajets as $trajet): ?>
        <tr>
            <td><?= $trajet['id'] ?></td>
            <td><?= htmlspecialchars($trajet['agence_depart']) ?></td>
            <td><?= htmlspecialchars($trajet['agence_arrivee']) ?></td>
            <td><?= $trajet['date_depart'] ?></td>
            <td><?= $trajet['date_arrivee'] ?></td>
            <td><?= $trajet['places_disponibles'] ?></td>
            <td><?= htmlspecialchars($trajet['contact_nom']) ?></td>
            <td>
                <a href="index.php?page=admin_delete_trajet&id=<?= $trajet['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce trajet ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>