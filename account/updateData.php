<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/config.php";

if (!isset($_SESSION['id'])) {
    http_response_code(403);
    header('Content-Type: application/json');
    
    echo json_encode([
        'error' => "Please log in"
    ]);
}

function updateUsername(array $data, mysqli $conn) {
    $username = $data['username'];
    $id = $_SESSION['id'];

    $stmt = $conn->prepare("UPDATE `users` SET `username`=? WHERE id=?");
    $stmt->bind_param("si", $username, $id);

    header('Content-Type: application/json');

    try {
        $stmt->execute();
        http_response_code(200);
        echo json_encode(["message" => "Nom d'utilisateur modifié.", "username" => $username]);
        $_SESSION['username'] = $username;
    } catch (mysqli_sql_exception $e) {

        $code = $e->getCode();

        if ($code === 1062) {
            http_response_code(409);
            echo json_encode(["error" => "Ce nom d'utilisateur est déjà pris.", "username" => $_SESSION['username']]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Erreur interne. Code : " . $code, "username" => $_SESSION['username']]);
        }
    }
}

function updateMail(array $data, mysqli $conn) {
    $email = $data['email'];
    $id = $_SESSION['id'];

    $stmt = $conn->prepare("UPDATE `users` SET `email`=? WHERE id=?");
    $stmt->bind_param("si", $email, $id);

    header('Content-Type: application/json');

    try {
        $stmt->execute();
        http_response_code(200);
        echo json_encode(["message" => "Email modifié.", "email" => $email]);
        $_SESSION['mail'] = $email;
    } catch (mysqli_sql_exception $e) {

        $code = $e->getCode();

        http_response_code(500);
        echo json_encode(["error" => "Erreur interne. Code : " . $code, "email" => $_SESSION['mail']]);
    }
}

function updateUmami(array $data, mysqli $conn) {
    $umami_consent = $data['umami_consent'] ? 1 : 0;
    $id = $_SESSION['id'];

    $stmt = $conn->prepare("UPDATE `users` SET `umami_consent`=? WHERE id=?");
    $stmt->bind_param("ii", $umami_consent, $id);

    header('Content-Type: application/json');

    try {
        $stmt->execute();
        http_response_code(200);
        echo json_encode(["message" => "Consentement modifié.", "umami_consent" => $umami_consent]);
        $_SESSION['umami_consent'] = $umami_consent;
    } catch (mysqli_sql_exception $e) {

        $code = $e->getCode();

        http_response_code(500);
        echo json_encode(["error" => "Erreur interne. Code : " . $code, "umami_consent" => $_SESSION['umami_consent']]);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "UPDATE") {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['type'])) {
        http_response_code(401);
        echo json_encode(["error" => "Champ 'type' attendus"]);
    }

    switch ($data['type']) {
        case 'username':
            updateUsername($data, $conn);
            break;

        case 'mail':
            updateMail($data, $conn);
            break;

        case 'umami_consent':
            updateUmami($data, $conn);
            break;
        
        default:
            http_response_code(401);
            echo json_encode(["error" => "Champ 'type' invalide"]);
            break;
    }
} else {
    error_log($_SERVER["REQUEST_METHOD"]);
}

?>