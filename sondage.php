<?php
session_start();

if (isset($_SESSION['deja_vote'])) {
    header("Location: tarbes.php");
    exit();
}

// Connexion MySQL
$conn = mysqli_connect("TAR2SVVW001", "root", "", "sondage_page_accueil", 3306);
if (!$conn) {
    die("Connexion échouée : " . mysqli_connect_error());
}

// Récupération de l'adresse IP
$ip = $_SERVER['REMOTE_ADDR'];

// Vérifier si l'utilisateur est enregistré
$sql = "SELECT username FROM utilisateurs WHERE ip = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $ip);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo "utilisateur inconnu !";
    exit();
}

$row = mysqli_fetch_assoc($result);
$username = $row['username'];

// Vérifier s'il a déjà voté
$sql_vote = "SELECT * FROM votes WHERE user = ?";
$stmt = mysqli_prepare($conn, $sql_vote);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result_vote = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result_vote) > 0) {
    header("Location: tarbes.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil Alsymex</title>
    <link rel="stylesheet" href="./style/sondage/style.css">
    <link rel="stylesheet" href="./style/bandeau/bandeau.css">
    <link rel="icon" type="image/x-icon" href="images/alcen.ico">
</head>

<body>
    <!-- Section de fond avec l'image -->
    <div class="background">
        <!-- Encart noir (overlay) contenant le titre et les icônes -->
        <div class="overlay">
            <div class="pages">
                <button onclick="vote(this, 'Noël 2025')"  class="page">
                    <img src="./background/sondage/noel.png" alt="">
                    <span class="tooltip">Noël 2025</span>
                </button>
                <button onclick="vote(this, 'Nouvelle an 2025')"  class="page">
                    <img src="./background/sondage/newyear.png" alt="">
                    <span class="tooltip">Nouvelle an 2025</span>
                </button>
                <button onclick="vote(this, 'St Valentin 2025')"  class="page">
                    <img src="./background/sondage/st valentin.png" alt="">
                    <span class="tooltip">St Valentin 2025</span>
                </button>
                <button onclick="vote(this, '1er avril 2025')"  class="page">
                    <img src="./background/sondage/1 avril.png" alt="">
                    <span class="tooltip">1er avril 2025</span>
                </button>
                <button onclick="vote(this, 'Pâque 2025')" class="page">
                    <img src="./background/sondage/pâque.png" alt="">
                    <span class="tooltip">Pâque 2025</span>
                </button>
                <button onclick="vote(this, 'Été 2025-Semaine 27')"  class="page">
                    <img src="./background/sondage/S27Ete2025.png" alt="">
                    <span class="tooltip">Été 2025-Semaine 27</span>
                </button>
                <button onclick="vote(this, 'Été 2025-Semaine 28')" class="page">
                    <img src="./background/sondage/S28Ete2025Ghibli.png" alt="">
                    <span class="tooltip">Été 2025-Semaine 28</span>
                </button>
                <button onclick="vote(this, 'Été 2025-Semaine 29')" class="page">
                    <img src="./background/sondage/S29Ete2025AndyWarhol.png" alt="">
                    <span class="tooltip">Été 2025-Semaine 29</span>
                </button>
                <button onclick="vote(this, 'Été 2025-Semaine 30')"  class="page">
                    <img src="./background/sondage/S30Ete2025Minecraft.png" alt="">
                    <span class="tooltip">Été 2025-Semaine 30</span>
                </button>
                <button onclick="vote(this, 'Été 2025-Semaine 34')" class="page">
                    <img src="./background/sondage/S34Ete2025Simpson.png" alt="">
                    <span class="tooltip">Été 2025-Semaine 34</span>
                </button>
                <button onclick="vote(this, 'Été 2025-Semaine 35')"  class="page">
                    <img src="./background/sondage/S35Ete2025Banksy.png" alt="">
                    <span class="tooltip">Été 2025-Semaine 35</span>
                </button>
                <button onclick="vote(this, 'Halloween 2025')" class="page">
                    <img src="./background/sondage/halloween.png" alt="">
                    <span class="tooltip">Halloween 2025</span>
                </button>
                <!-- Ajoutez d'autres icônes et liens ici -->
            </div>

            <div id="popup" class="popup">
                <div class="popup-content">
                    <p id="popup-text">Merci pour votre vote !</p>
                    <button onclick="closePopup()">Fermer</button>
                </div>
            </div>

        </div>
    </div>

    <!-- Bandeau LED -->
    <div class="led-banner">
        <div id="led-dynamic-text"></div>
    </div>

    <script src="./js/bandeau/bandeauSondage.js?v=<?= time(); ?>"></script>
    <script src="./js/sondage/popup.js?v=<?= time(); ?>"></script>
</body>

</html>