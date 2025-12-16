<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Covoiturage</title>
    <link href="../public/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <h1>Trajets disponibles</h1>
    <ul class="list-group mt-3">
        <?php foreach ($trajets as $trajet): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <?= htmlspecialchars($trajet['agence_depart']) ?> → <?= htmlspecialchars($trajet['agence_arrivee']) ?> 
                    (Départ : <?= $trajet['date_depart'] ?>, Places dispo : <?= $trajet['places_disponibles'] ?>)
                </div>
                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#trajetModal<?= $trajet['id'] ?>">
                    Détails
                </button>
            </li>

            <!-- Modal pour chaque trajet -->
            <div class="modal fade" id="trajetModal<?= $trajet['id'] ?>" tabindex="-1" aria-labelledby="trajetModalLabel<?= $trajet['id'] ?>" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="trajetModalLabel<?= $trajet['id'] ?>">
                        Détails du trajet : <?= htmlspecialchars($trajet['agence_depart']) ?> → <?= htmlspecialchars($trajet['agence_arrivee']) ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                  </div>
                  <div class="modal-body">
                    <p><strong>Agence de départ :</strong> <?= htmlspecialchars($trajet['agence_depart']) ?></p>
                    <p><strong>Date et heure de départ :</strong> <?= $trajet['date_depart'] ?></p>
                    <p><strong>Agence d'arrivée :</strong> <?= htmlspecialchars($trajet['agence_arrivee']) ?></p>
                    <p><strong>Date et heure d'arrivée :</strong> <?= $trajet['date_arrivee'] ?></p>
                    <p><strong>Nombre total de places :</strong> <?= $trajet['places_total'] ?></p>
                    <p><strong>Places disponibles :</strong> <?= $trajet['places_disponibles'] ?></p>
                    <hr>
                    <p><strong>Contact :</strong></p>
                    <p>Nom : <?= htmlspecialchars($trajet['contact_nom']) ?></p>
                    <p>Email : <?= htmlspecialchars($trajet['contact_email']) ?></p>
                    <p>Téléphone : <?= htmlspecialchars($trajet['contact_tel']) ?></p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                  </div>
                </div>
              </div>
            </div>
        <?php endforeach; ?>
    </ul>
</div>

<script src="../public/js/bootstrap.bundle.min.js"></script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
