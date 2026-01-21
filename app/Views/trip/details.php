<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trip Details</title>
    <link href="../../public/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-5" style="max-width: 600px;">
    <h2>Trip Details</h2>

    <p><strong>Departure Agency:</strong> <?= htmlspecialchars($trip['departure_city'] ?? '') ?></p>
    <p><strong>Departure Date & Time:</strong> <?= htmlspecialchars($trip['departure_datetime'] ?? '') ?></p>

    <p><strong>Arrival Agency:</strong> <?= htmlspecialchars($trip['arrival_city'] ?? '') ?></p>
    <p><strong>Arrival Date & Time:</strong> <?= htmlspecialchars($trip['arrival_datetime'] ?? '') ?></p>

    <p><strong>Total Seats:</strong> <?= htmlspecialchars($trip['total_seats'] ?? '') ?></p>
    <p><strong>Available Seats:</strong> <?= htmlspecialchars($trip['available_seats'] ?? '') ?></p>

    <h4>Contact:</h4>
    <p><strong>Name:</strong> <?= htmlspecialchars(($trip['contact_first_name'] ?? '') . ' ' . ($trip['contact_last_name'] ?? '')) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($trip['contact_email'] ?? '') ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($trip['contact_phone'] ?? '') ?></p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
