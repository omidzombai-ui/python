<?php

require "db.php";

$gebruikersnaam = "admin";
$wachtwoord = password_hash("Admin123!", PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO admins (gebruikersnaam, wachtwoord)
            VALUES (:gebruikersnaam, :wachtwoord)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "gebruikersnaam" => $gebruikersnaam,
        "wachtwoord" => $wachtwoord
    ]);

    echo "Admin is aangemaakt!";

} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Admin aanmaken is niet gelukt.";
}

