
<?php

session_start();
require "db.php";

$fout = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $gebruikersnaam = trim($_POST["gebruikersnaam"] ?? "");
    $wachtwoord = $_POST["wachtwoord"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT * FROM admins WHERE gebruikersnaam = :naam"
    );

    $stmt->execute([
        "naam" => $gebruikersnaam
    ]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($wachtwoord, $admin["wachtwoord"])) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_naam"] = $admin["gebruikersnaam"];

        header("Location: dashboard.php");
        exit;

    } else {
        $fout = "Gebruikersnaam of wachtwoord is niet juist.";
    }
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZS Sport AI - Admin Login</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body>

<div class="login-box">

    <h1>ZS Sport AI</h1>

    <h2>Admin Login</h2>

    <p>Log in op het beheerpaneel</p>

    <?php if ($fout): ?>
        <p class="error">
            <?= htmlspecialchars($fout) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="gebruikersnaam"
            placeholder="Gebruikersnaam"
            required
        >

        <input
            type="password"
            name="wachtwoord"
            placeholder="Wachtwoord"
            required
        >

        <button type="submit">Inloggen</button>

    </form>

</div>

</body>
</html>

