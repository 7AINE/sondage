<?php
session_start();

$conn = mysqli_connect("TAR2SVVW001", "root", "", "sondage_page_accueil", 3306);
if (!$conn) {
    http_response_code(500);
    die("Erreur connexion MySQL : " . mysqli_connect_error());
}

$ip = $_SERVER['REMOTE_ADDR'];

$sql_user = "SELECT username FROM utilisateurs WHERE ip = ?";
$stmt = mysqli_prepare($conn, $sql_user);
mysqli_stmt_bind_param($stmt, "s", $ip);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    http_response_code(400);
    die("Aucun utilisateur associé à cette IP");
}

$row = mysqli_fetch_assoc($result);
$username = $row['username'];

$choix = $_POST['choix'] ?? '';

if (empty($choix)) {
    http_response_code(400);
    die("Aucun choix reçu.");
}

$sql_check = "SELECT * FROM votes WHERE user = ?";
$stmt = mysqli_prepare($conn, $sql_check);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    http_response_code(409);
    die("L'utilisateur a déjà voté.");
}

$sql_insert = "INSERT INTO votes (user, choix) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $sql_insert);
mysqli_stmt_bind_param($stmt, "ss", $username, $choix);

if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    die("Erreur MySQL : " . mysqli_stmt_error($stmt));
}

$_SESSION['deja_vote'] = true;
echo "Vote enregistré avec succès.";
?>