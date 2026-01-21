
<h1>Available trips</h1>

<?php if (empty($trips)): ?>
    <div class="alert alert-info mt-3">
        No trips available at the moment.
    </div>
<?php else: ?>
    <ul class="list-group mt-3">
        <?php foreach ($trips as $trip): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>From:</strong>
                    <?= htmlspecialchars($trip['departure_agency_name']) ?>
                    →
                    <strong>To:</strong>
                    <?= htmlspecialchars($trip['arrival_agency_name']) ?>
                    <br>

                    <strong>Departure:</strong>
                    <?= htmlspecialchars($trip['departure_datetime']) ?><br>

                    <strong>Arrival:</strong>
                    <?= htmlspecialchars($trip['arrival_datetime']) ?><br>

                    <strong>Available seats:</strong>
                    <?= (int) $trip['available_seats'] ?>
                </div>

                <?php if (isset($_SESSION['user'])): ?>
                    <div class="d-flex gap-2">

                        <a href="index.php?page=trip-details&id=<?= (int) $trip['id'] ?>"
                           class="btn btn-info btn-sm">
                            Details
                        </a>

                        <?php if (
                            $trip['author_id'] === $_SESSION['user']['id']
                            || $_SESSION['user']['role'] === 'admin'
                        ): ?>

                            <a href="index.php?page=trip-edit&id=<?= (int) $trip['id'] ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="index.php?page=trip-delete&id=<?= (int) $trip['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this trip?')">
                                Delete
                            </a>

                        <?php endif; ?>

                    </div>
                <?php endif; ?>

            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
