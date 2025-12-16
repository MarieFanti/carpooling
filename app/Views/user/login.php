<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Connexion - Covoiturage</title>
        <link href="../public/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . '/../layouts/header.php'; ?>

        <div class="container mt-5" style="max-width: 400px;">
            <h2>Connexion</h2>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

             <form method="post" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary">Se connecter</button>
            </form>
        </div>

        <?php require __DIR__ . '/../layouts/footer.php'; ?>
    </body>
</html>
