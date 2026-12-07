
<?php
require "db.php";

$gebruikersnaam = "admin";
$wachtwoord = password_hash("Admin123!", PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (gebruikersnaam, wachtwoord)
        VALUES (:gebruikersnaam, :wachtwoord)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    "gebruikersnaam" => $gebruikersnaam,
    "wachtwoord" => $wachtwoord
]);

echo "Admin is aangemaakt!";
