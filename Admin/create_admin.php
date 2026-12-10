
<?php

require "db.php";

$gebruikersnaam = "Ali";
$wachtwoord = password_hash("DLstart05052002", PASSWORD_DEFAULT);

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
    echo "Fout: " . htmlspecialchars($e->getMessage());
}


