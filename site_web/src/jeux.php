<?php
session_start();

if (!isset($_SESSION["login"]) ||
        !isset($_SESSION["role"]) ||
        !in_array($_SESSION["role"], ["joueur", "adminweb", "adminsys"], true)) {
    header("Location: connexion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeux - SmartGames</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header class="entete">
    <a class="logo" href="../../index.php">
        <img class="logo-image" src="../img/logo.png" alt="Logo SmartGames">
        <span>SmartGames</span>
    </a>

    <nav>
        <a href="../../index.php">Accueil</a>
        <a class="actif" href="jeux.php">Jeux</a>
        <a class="bouton bouton-secondaire" href="deconnexion.php">Déconnexion</a>
        <a class="bouton bouton-profil" href="profil.php">Profil</a>
    </nav>
</header>

<main class="module">
    <div class="fil-ariane">
        <a href="../../index.php">Accueil</a>
        <span>/</span>
        Jeux
    </div>

    <section class="bandeau-module">
        <p class="sur-titre">Espace de jeu</p>
        <h1>Nos jeux</h1>
        <p>Choisissez un jeu et tentez de relever le défi proposé par SmartGames.</p>
    </section>

    <section class="zone-jeu">
        <div class="titre-zone-jeu">
            <div>
                <p class="sur-titre">Jeu disponible</p>
                <h2>Will you escape ?</h2>
            </div>
            <span class="statut-module">Disponible</span>
        </div>

        <div class="plateau-jeu">
            <h3>Explorez le campus et résolvez les énigmes</h3>
            <p>
                Vous avez 4 minutes pour résoudre les 8 énigmes cachées dans les bâtiments.
                Trouvez toutes les bonnes réponses avant la fin du chronomètre !
            </p>
        </div>

        <div class="actions-jeu">
            <a class="bouton bouton-primaire" href="will_you_escape.php">Lancer le jeu</a>
            <a class="bouton bouton-secondaire" href="../../index.php">Retour à l'accueil</a>
        </div>
    </section>
</main>

<footer>
    <p>SmartGames - SAE 3 BUT Informatique</p>
</footer>
</body>
</html>
