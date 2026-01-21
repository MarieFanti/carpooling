<?php
// Mot de passe pour l'utilisateur
$userPassword = 'user1234';

// Mot de passe pour l'admin
$adminPassword = 'admin1234';

// Générer les hash bcrypt
$userHash = password_hash($userPassword, PASSWORD_DEFAULT);
$adminHash = password_hash($adminPassword, PASSWORD_DEFAULT);

echo "User hash: $userHash\n";
echo "Admin hash: $adminHash\n";
?>