<?php
/** @var string $mode */
/** @var array<int, string> $errors */
/** @var string $city */

$title = ($mode === 'edit') ? 'Modifier une agence' : 'Créer une agence';
?>

<h2><?= htmlspecialchars($title) ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <div><?= htmlspecialchars($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="mt-3" style="max-width: 500px;">
    <div class="mb-3">
        <label class="form-label">Ville</label>
        <input type="text" name="city" class="form-control"
               value="<?= htmlspecialchars($city) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">
        <?= $mode === 'edit' ? 'Enregistrer' : 'Créer' ?>
    </button>

    <a href="index.php?page=admin-agencies" class="btn btn-secondary">Annuler</a>
</form>