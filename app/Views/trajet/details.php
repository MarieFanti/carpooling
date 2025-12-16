<?php
// $trajet doit être passé par le contrôleur
// Exemple : $trajet = Trajet::getById($id);
?>

<div class="modal" id="trajetDetailsModal" tabindex="-1" aria-labelledby="trajetDetailsLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="trajetDetailsLabel">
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

<script>
    // Si tu veux ouvrir la modale automatiquement
    var myModal = new bootstrap.Modal(document.getElementById('trajetDetailsModal'));
    myModal.show();
</script>