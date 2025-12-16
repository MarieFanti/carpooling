<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des employés</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1>Liste des employés</h1>
    <ul class="list-group">
        <?php foreach($employees as $emp): ?>
            <li class="list-group-item"><?= htmlspecialchars($emp['firstname'] . ' ' . $emp['lastname']) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
</body>
</html>
