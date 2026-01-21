<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Trajets (admin)</h2>
</div>

<?php if (empty($trips)): ?>
    <div class="alert alert-info">Aucun trajet.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Départ</th>
                <th>Arrivée</th>
                <th>Dates</th>
                <th>Places</th>
                <th>Contact</th>
                <th class="text-end">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($trips as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['departure_agency_name']) ?></td>
                    <td><?= htmlspecialchars($t['arrival_agency_name']) ?></td>
                    <td>
                        <div><strong>Dep:</strong> <?= htmlspecialchars($t['departure_datetime']) ?></div>
                        <div><strong>Arr:</strong> <?= htmlspecialchars($t['arrival_datetime']) ?></div>
                    </td>
                    <td>
                        <?= (int)$t['available_seats'] ?> / <?= (int)$t['total_seats'] ?>
                    </td>
                    <td>
                        <div><?= htmlspecialchars(($t['contact_first_name'] ?? '') . ' ' . ($t['contact_last_name'] ?? '')) ?></div>
                        <div class="small text-muted"><?= htmlspecialchars($t['contact_email'] ?? '') ?></div>
                    </td>
                    <td class="text-end">
                        <a class="btn btn-outline-danger btn-sm"
                           href="index.php?page=admin-trip-delete&id=<?= (int)$t['id'] ?>"
                           onclick="return confirm('Supprimer ce trajet ?');">
                            Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
