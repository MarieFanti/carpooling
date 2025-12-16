<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le trajet</title>
    <link href="../public/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-5" style="max-width: 600px;">
    <h2>Modifier le trajet</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label for="agence_depart" class="form-label">Agence de départ</label>
            <input type="text" class="form-control" id="agence_depart" name="agence_depart" value="<?= htmlspecialchars($trajet['agence_depart']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="agence_arrivee" class="form-label">Agence d'arrivée</label>
            <input type="text" class="form-control" id="agence_arrivee" name="agence_arrivee" value="<?= htmlspecialchars($trajet['agence_arrivee']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="date_depart" class="form-label">Date et heure de départ</label>
            <input type="datetime-local" class="form-control" id="date_depart" name="date_depart" value="<?= date('Y-m-d\TH:i', strtotime($trajet['date_depart'])) ?>" required>
        </div>

        <div class="mb-3">
            <label for="date_arrivee" class="form-label">Date et heure d'arrivée</label>
            <input type="datetime-local" class="form-control" id="date_arrivee" name="date_arrivee" value="<?= date('Y-m-d\TH:i', strtotime($trajet['date_arrivee'])) ?>" required>
        </div>

        <div class="mb-3">
            <label for="places_total" class="form-label">Nombre de places</label>
            <input type="number" class="form-control" id="places_total" name="places_total" value="<?= $trajet['places_total'] ?>" min="1" required>
        </div>

        <div class="mb-3">
            <label for="contact_tel" class="form-label">Téléphone</label>
            <input type="text" class="form-control" id="contact_tel" name="contact_tel" value="<?= htmlspecialchars($trajet['contact_tel']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="index.php?page=delete&id=<?= $trajet['id'] ?>" class="btn btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer ce trajet ?');">Supprimer</a>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>