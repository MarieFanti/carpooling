<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">

        <a class="navbar-brand" href="index.php?page=home">
            Carpooling
        </a>

        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">

                <?php if (isset($_SESSION['user'])): ?>

                    <li class="nav-item me-3">
                        Bonjour <?= htmlspecialchars($_SESSION['user']['firstname']) ?>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=home">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=trips">Trips</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=profile">Profile</a>
                    </li>

                    <li class="nav-item ms-2">
                        <a href="index.php?page=trip_create" class="btn btn-success btn-sm">
                            Proposer un trajet
                        </a>
                    </li>

                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <li class="nav-item ms-2">
                            <a class="nav-link" href="index.php?page=dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=users">Users</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item ms-3">
                        <a class="nav-link text-danger" href="index.php?page=logout">
                            Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=login">Login</a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>