<h2>Trips List</h2>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Departure</th>
        <th>Arrival</th>
        <th>Departure Date</th>
        <th>Arrival Date</th>
        <th>Available Seats</th>
        <th>Contact</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($trips as $trip): ?>
        <tr>
            <td><?= (int)$trip['id'] ?></td>
            <td><?= htmlspecialchars($trip['departure_agency_name'] ?? 'Unknown') ?></td>
            <td><?= htmlspecialchars($trip['arrival_agency_name'] ?? 'Unknown') ?></td>
            <td><?= htmlspecialchars($trip['departure_datetime']) ?></td>
            <td><?= htmlspecialchars($trip['arrival_datetime']) ?></td>
            <td><?= (int)$trip['available_seats'] ?></td>
            <td><?= htmlspecialchars($trip['contact_first_name'] . ' ' . $trip['contact_last_name']) ?></td>
            <td>
                <a href="index.php?page=admin_delete_trip&id=<?= (int)$trip['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this trip?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>