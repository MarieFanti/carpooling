<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Trip</title>
    <link href="../../public/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-5" style="max-width: 600px;">
    <h2>Create a New Trip</h2>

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
                <option value="">Select agency</option>
                <?php foreach ($agencies as $agency): ?>
                    <option value="<?= (int)$agency['id'] ?>"><?= htmlspecialchars($agency['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="arrival_agency_id" class="form-label">Arrival Agency</label>
            <select id="arrival_agency_id" name="arrival_agency_id" class="form-select" required>
                <option value="">Select agency</option>
                <?php foreach ($agencies as $agency): ?>
                    <option value="<?= (int)$agency['id'] ?>"><?= htmlspecialchars($agency['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="departure_datetime" class="form-label">Departure Date & Time</label>
            <input type="datetime-local" class="form-control" id="departure_datetime" name="departure_datetime" required>
        </div>

        <div class="mb-3">
            <label for="arrival_datetime" class="form-label">Arrival Date & Time</label>
            <input type="datetime-local" class="form-control" id="arrival_datetime" name="arrival_datetime" required>
        </div>

        <div class="mb-3">
            <label for="total_seats" class="form-label">Total Seats</label>
            <input type="number" class="form-control" id="total_seats" name="total_seats" min="1" required>
        </div>

        <button type="submit" class="btn btn-primary">Create Trip</button>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
