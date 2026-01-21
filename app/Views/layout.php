<?php
// app/Views/layout.php
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Carpooling</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="public/css/bootstrap.min.css">
</head>
<body>

<header class="bg-light p-3 mb-4">
    <?php require __DIR__ . '/layouts/header.php'; ?>
</header>

<main class="container">
    <?php
    // Vue spécifique injectée par le contrôleur
    if (isset($view)) {
        require $view;
    }
    ?>
</main>

<?php require __DIR__ . '/layouts/footer.php'; ?>

</body>
</html>