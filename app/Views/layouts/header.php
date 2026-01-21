<?php
$user = $_SESSION['user'] ?? null;
$isLoggedIn = isset($user);

$role = strtolower(trim((string)($user['role'] ?? '')));
$isAdmin = $isLoggedIn && ($role === 'admin');
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-semibold" href="index.php?page=<?= $isAdmin ? 'admin-dashboard' : 'home' ?>">
            Touche pas au Klaxon
        </a>

        <!-- Burger -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <?php if (!$isLoggedIn): ?>
                <!-- Guest -->
                <div class="ms-auto">
                    <a class="btn btn-primary btn-sm" href="index.php?page=login">Connexion</a>
                </div>

            <?php elseif ($isAdmin): ?>
                <!-- Admin -->
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=admin-dashboard">Tableau de bord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=users">Utilisateurs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=admin-agencies">Agences</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=admin-trips">Trajets</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-danger btn-sm" href="index.php?page=logout">Déconnexion</a>
                    </li>
                </ul>

            <?php else: ?>
                <!-- User -->
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="btn btn-success btn-sm" href="index.php?page=trip-create">Proposer un trajet</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text">
                            <?= htmlspecialchars(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger btn-sm" href="index.php?page=logout">Déconnexion</a>
                    </li>
                </ul>
            <?php endif; ?>

        </div>
    </div>
</nav>
