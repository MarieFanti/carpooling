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
                    <strong>From:</strong> <?= htmlspecialchars($trip['departure_agency_name']) ?>
                    →
                    <strong>To:</strong> <?= htmlspecialchars($trip['arrival_agency_name']) ?>
                    <br>
                    <strong>Departure:</strong> <?= htmlspecialchars($trip['departure_datetime']) ?><br>
                    <strong>Arrival:</strong> <?= htmlspecialchars($trip['arrival_datetime']) ?><br>
                    <strong>Available seats:</strong> <?= (int)$trip['available_seats'] ?>
                </div>

                <?php if (isset($_SESSION['user'])): ?>
                    <div>
                        <a href="index.php?page=trip_details&id=<?= (int)$trip['id'] ?>"
                           class="btn btn-info btn-sm">
                            Details
                        </a>
                    </div>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
