<?php

// Récupère le username depuis le batch
$username = $_POST['username'] ?? '';

if (!$username) {
    http_response_code(400);
    exit("Aucun nom d'utilisateur reçu.");
}

$ip = $_SERVER['REMOTE_ADDR'];

// Connexion à la base
$conn = mysqli_connect("TAR2SVVW001", "root", "", "sondage_page_accueil", 3306);
if (!$conn) {
    http_response_code(500);
    exit("Erreur connexion SQL");
}

// Vérifie si l'utilisateur existe déjà
$sql_check = "SELECT ip FROM utilisateurs WHERE username = ?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Nouvel utilisateur => insertion
    $sql_insert = "INSERT INTO utilisateurs (username, ip) VALUES (?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ss", $username, $ip);
    $stmt_insert->execute();
    $stmt_insert->close();
} else {
    // Utilisateur existant => mise à jour si IP différente
    $row = $result->fetch_assoc();
    if ($row['ip'] !== $ip) {
        $sql_update = "UPDATE utilisateurs SET ip = ? WHERE username = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ss", $ip, $username);
        $stmt_update->execute();
        $stmt_update->close();
    }
}

$stmt->close();
$conn->close();
?>

