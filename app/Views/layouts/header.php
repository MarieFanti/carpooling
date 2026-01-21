<?php if (isset($_SESSION['user'])): ?>

    <span>Bonjour <?= htmlspecialchars($_SESSION['user']['firstname']) ?></span>

    <a href="index.php?page=home">Home</a>
    <a href="index.php?page=trips">Trips</a>
    <a href="index.php?page=profile">Profile</a>

    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=users">Users</a>
    <?php endif; ?>

    <a href="index.php?page=logout">Logout</a>

<?php else: ?>

    <a href="index.php?page=login">Login</a>

<?php endif; ?>
