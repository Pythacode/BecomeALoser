<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php';

// Vérification
if (!isset($_GET["code"])) {
    die("Code manquant");
}

if (!isset($_SESSION['discord_state']) || !isset($_GET['state']) || $_GET['state'] !== $_SESSION['discord_state']) {
    die("Erreur : State invalide (CSRF). <a href='/'>Retour à l'accueil</a>");
}

$code = $_GET["code"];

$redirectUri = "https://" . $_SERVER['HTTP_HOST'] . "/become-a-loser/discord-callback.php";

$data = [
    "client_id" => $clientId,
    "client_secret" => $clientSecret,
    "grant_type" => "authorization_code",
    "code" => $code,
    "redirect_uri" => $redirectUri
];

$ch = curl_init("https://discord.com/api/oauth2/token");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$token = json_decode($response, true)["access_token"] ?? null;
if (!$token) {
    error_log(json_decode($response, true));
    error_log($curlError);
    die("Erreur OAuth");
}

$ch = curl_init("https://discord.com/api/users/@me");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $token"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$user = json_decode(curl_exec($ch), true);
curl_close($ch);

// Données récupérées
$discordId = $user["id"];
$username = $user["global_name"] ?? $user["username"];
$email = $user["email"] ?? "";

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}

$url = "https://discord.com/api/v10/users/@me/channels";

$data = [
    "recipient_id" => $discordId
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bot $botToken",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$channel = json_decode($response, true);
$channelId = $channel["id"];

// Vérifier si le nom existe déjà
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $username . '-1';
}

$stmt = $conn->prepare("INSERT INTO `users` (`username`, `email`, `method`, `discordID`, `channelID`) VALUES  (?, ?, 'discord', ?, ?)");
$stmt->bind_param("ssii", $username, $email, $discordId, $channelId);
$stmt->execute();

$lastId = $conn->insert_id;

$stmt->close();
$conn->close();

$message = "Become a loser\n\nVotre compte à été crée, vous recevrez les messages perdants.";

$url = "https://discord.com/api/v10/channels/$channelId/messages";

$data = [
    "content" => $message
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bot $botToken",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

session_regenerate_id(true);
$_SESSION['id'] = $lastId;
$_SESSION['mail'] = $email;
$_SESSION['username'] = $username;
$_SESSION['method'] = 'discord';
$_SESSION['umami_consent'] = true;
$_SESSION['is_admin'] = false;

header("Location: /account/");