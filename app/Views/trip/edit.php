<?php
/** @var array<int, array<string, mixed>> $agencies */
/** @var array<string, mixed> $trip */
/** @var array<int, string> $errors */
?>

<div class="mt-5" style="max-width: 600px;">
    <h2>Edit Trip</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label for="departure_agency_id" class="form-label">Departure Agency</label>
            <select id="departure_agency_id" name="departure_agency_id" class="form-select" required>
                <?php foreach ($agencies as $agency): ?>
                    <option value="<?= (int)$agency['id'] ?>"
                        <?= ((int)$agency['id'] === (int)$trip['departure_agency_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($agency['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="arrival_agency_id" class="form-label">Arrival Agency</label>
            <select id="arrival_agency_id" name="arrival_agency_id" class="form-select" required>
                <?php foreach ($agencies as $agency): ?>
                    <option value="<?= (int)$agency['id'] ?>"
                        <?= ((int)$agency['id'] === (int)$trip['arrival_agency_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($agency['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="departure_datetime" class="form-label">Departure Date & Time</label>
            <input type="datetime-local" class="form-control" id="departure_datetime" name="departure_datetime"
                   value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($trip['departure_datetime']))) ?>" required>
        </div>

        <div class="mb-3">
            <label for="arrival_datetime" class="form-label">Arrival Date & Time</label>
            <input type="datetime-local" class="form-control" id="arrival_datetime" name="arrival_datetime"
                   value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($trip['arrival_datetime']))) ?>" required>
        </div>

        <div class="mb-3">
            <label for="total_seats" class="form-label">Total Seats</label>
            <input type="number" class="form-control" id="total_seats" name="total_seats"
                   value="<?= (int)$trip['total_seats'] ?>" min="1" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Trip</button>

        <a href="index.php?page=trip-delete&id=<?= (int)$trip['id'] ?>"
           class="btn btn-danger"
           onclick="return confirm('Are you sure you want to delete this trip?')">
            Delete
        </a>

        <a href="index.php?page=home" class="btn btn-secondary">Cancel</a>
    </form>
</div>