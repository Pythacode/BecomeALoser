<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php';


if (!isset($_SESSION['id'])) {
    header("Location: /");
    exit;
}
session_destroy();

?>

<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/res/css/index.css" type="text/css" />
    <link rel="stylesheet" href="/res/css/user-dashboard.css" type="text/css" />
    <script src="/res/js/account.js" defer></script>
    <script src="/res/js/api.js" defer></script>
    <title>Déconection - LostMe</title>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/res/php/nav.php"; ?>
    <h1>Vous vez été déconnecté</h1>
    <div>
        <a href="/" class="button">Accueil</a>
        <a href="/login/" class="button">Se reconnecter</a>
    </div>
</body>
</html>