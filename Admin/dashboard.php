
<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>ZS Sport AI - Admin Dashboard</title>
</head>

<body>

    <h1>Welkom in het adminpanel!</h1>

    <p>
        Hallo
        <?= htmlspecialchars($_SESSION["admin_naam"]) ?>!
    </p>

    <p>Je bent succesvol ingelogd.</p>

    <a href="logout.php">Uitloggen</a>

</body>
</html>
