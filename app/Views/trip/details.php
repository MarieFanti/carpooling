<div class="mt-5" style="max-width: 600px;">
    <h2>Trip Details</h2>

    <p><strong>Departure Agency:</strong> <?= htmlspecialchars($trip['departure_agency_name'] ?? '') ?></p>
    <p><strong>Departure Date & Time:</strong> <?= htmlspecialchars($trip['departure_datetime'] ?? '') ?></p>

    <p><strong>Arrival Agency:</strong> <?= htmlspecialchars($trip['arrival_agency_name'] ?? '') ?></p>
    <p><strong>Arrival Date & Time:</strong> <?= htmlspecialchars($trip['arrival_datetime'] ?? '') ?></p>

    <p><strong>Total Seats:</strong> <?= (int)($trip['total_seats'] ?? 0) ?></p>
    <p><strong>Available Seats:</strong> <?= (int)($trip['available_seats'] ?? 0) ?></p>

    <h4 class="mt-4">Contact</h4>
    <p><strong>Name:</strong>
        <?= htmlspecialchars(($trip['contact_first_name'] ?? '') . ' ' . ($trip['contact_last_name'] ?? '')) ?>
    </p>
    <p><strong>Email:</strong> <?= htmlspecialchars($trip['contact_email'] ?? '') ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($trip['contact_phone'] ?? '') ?></p>

    <a href="index.php?page=home" class="btn btn-secondary mt-3">Back</a>
</div>
