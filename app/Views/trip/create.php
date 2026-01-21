<?php
/** @var array<int, array<string, mixed>> $agencies */
/** @var array<int, string> $errors */
?>

<h2>Create a New Trip</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="mt-4" style="max-width: 600px;">
    <div class="mb-3">
        <label class="form-label">Departure Agency</label>
        <select name="departure_agency_id" class="form-select" required>
            <option value="">Select agency</option>
            <?php foreach ($agencies as $agency): ?>
                <option value="<?= (int)$agency['id'] ?>">
                    <?= htmlspecialchars($agency['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Arrival Agency</label>
        <select name="arrival_agency_id" class="form-select" required>
            <option value="">Select agency</option>
            <?php foreach ($agencies as $agency): ?>
                <option value="<?= (int)$agency['id'] ?>">
                    <?= htmlspecialchars($agency['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Departure Date & Time</label>
        <input type="datetime-local" name="departure_datetime" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Arrival Date & Time</label>
        <input type="datetime-local" name="arrival_datetime" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Total Seats</label>
        <input type="number" name="total_seats" class="form-control" min="1" required>
    </div>

    <button type="submit" class="btn btn-primary">Create Trip</button>
</form>