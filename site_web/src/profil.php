<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: connexion.php");
    exit();
}

require_once __DIR__ . "/fonctions.php";

$connexion = connecter("localhost", "sae26_user", "password");
mysqli_select_db($connexion, "sae26");

$loginSession = $_SESSION["login"];
$login = htmlspecialchars($loginSession, ENT_QUOTES, "UTF-8");

$sql = "SELECT id_u, date_inscription FROM users WHERE login_u = ?";
$stmt = mysqli_prepare($connexion, $sql);
mysqli_stmt_bind_param($stmt, "s", $loginSession);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($resultat);
$idUtilisateur = (int)($user["id_u"] ?? 0);
$dateInscription = $user["date_inscription"] ?? null;
$_SESSION["id_u"] = $idUtilisateur;
mysqli_stmt_close($stmt);

// Nombre de parties terminées
$sql = "SELECT COUNT(*) AS total
        FROM resultats_jeux
        WHERE id_u = ?";
$stmt = mysqli_prepare($connexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $idUtilisateur);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$partiesTerminees = (int) (mysqli_fetch_assoc($resultat)["total"] ?? 0);
mysqli_stmt_close($stmt);

// Nombre de jeux actuellement en cours
$sql = "SELECT COUNT(*) AS total
        FROM parties_en_cours
        WHERE id_u = ?";
$stmt = mysqli_prepare($connexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $idUtilisateur);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$jeuxEnCours = (int) (mysqli_fetch_assoc($resultat)["total"] ?? 0);
mysqli_stmt_close($stmt);

// Historique des cinq dernières parties terminées
$sql = "SELECT jeu, resultat, enigmes_resolues, temps_restant, date_fin
        FROM resultats_jeux
        WHERE id_u = ?
        ORDER BY date_fin DESC
        LIMIT 5";
$stmt = mysqli_prepare($connexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $idUtilisateur);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$historique = [];
while ($ligne = mysqli_fetch_assoc($resultat)) {
    $historique[] = $ligne;
}
mysqli_stmt_close($stmt);

// Parties actuellement en cours
$sql = "SELECT jeu, enigmes_resolues, temps_restant, date_maj
        FROM parties_en_cours
        WHERE id_u = ?
        ORDER BY date_maj DESC";
$stmt = mysqli_prepare($connexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $idUtilisateur);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$partiesActuelles = [];
while ($ligne = mysqli_fetch_assoc($resultat)) {
    $partiesActuelles[] = $ligne;
}
mysqli_stmt_close($stmt);

deconnecter($connexion);

// Préparation d'une liste commune : parties en cours + parties terminées
$jeuxRecents = [];

foreach ($partiesActuelles as $partie) {
    $partie["type"] = "cours";
    $partie["date_affichage"] = $partie["date_maj"];
    $jeuxRecents[] = $partie;
}

foreach ($historique as $partie) {
    $partie["type"] = "termine";
    $partie["date_affichage"] = $partie["date_fin"];
    $jeuxRecents[] = $partie;
}

usort($jeuxRecents, function ($a, $b) {
    return strtotime($b["date_affichage"]) <=> strtotime($a["date_affichage"]);
});

$jeuxRecents = array_slice($jeuxRecents, 0, 5);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - SmartGames</title>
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
        <a href="jeux.php">Jeux</a>
        <a class="bouton bouton-secondaire" href="deconnexion.php">Déconnexion</a>
        <a class="bouton bouton-profil" href="profil.php">Profil</a>
    </nav>
</header>

<main class="page-profil">
    <div class="fil-ariane">
        <a href="../../index.php">Accueil</a>
        <span>/</span>
        Profil
    </div>

    <section class="banniere-profil">
        <div class="avatar-profil"><?php echo strtoupper(substr($loginSession, 0, 1)); ?></div>
        <div>
            <p class="sur-titre">Espace joueur</p>
            <h1>Bonjour <?php echo $login; ?> !</h1>
            <p>Prêt à relever un nouveau défi sur SmartGames ?</p>
        </div>
    </section>

    <section class="statistiques">
        <article>
            <strong>3</strong>
            <span>Jeux disponibles</span>
        </article>
        <article>
            <strong><?php echo $partiesTerminees; ?></strong>
            <span>Parties terminées</span>
        </article>
        <article>
            <strong><?php echo $jeuxEnCours; ?></strong>
            <span>Jeux en cours</span>
        </article>
    </section>

    <div class="contenu-profil">
        <section class="carte-profil carte-informations">
            <div class="titre-carte">
                <h2>Mes informations</h2>
                <span class="badge-joueur">Joueur inscrit</span>
            </div>

            <dl>
                <div>
                    <dt>Nom d'utilisateur</dt>
                    <dd><?php echo $login; ?></dd>
                </div>
                <div>
                    <dt>Inscription</dt>
                    <dd>
                        <?php
                        if ($dateInscription !== null) {
                            $date = new DateTime($dateInscription);
                            echo $date->format("d/m/Y");
                        } else {
                            echo "Non disponible";
                        }
                        ?>
                    </dd>
                </div>
            </dl>
        </section>

        <section class="carte-profil carte-securite">
            <h2>Sécurité du compte</h2>
            <p>Votre mot de passe peut être modifié à tout moment.</p>
            <a class="bouton bouton-profil" href="#mdp">Modifier mon mot de passe</a>
        </section>

        <section class="carte-profil jeux-recents">
            <div class="titre-carte">
                <h2>Jeux récemment joués</h2>
                <a href="jeux.php">Voir les jeux</a>
            </div>

            <?php if (count($jeuxRecents) === 0): ?>
                <p>Aucune partie jouée pour le moment.</p>
            <?php else: ?>
                <?php foreach ($jeuxRecents as $index => $partie): ?>
                    <?php
                    $nomJeu = htmlspecialchars($partie["jeu"], ENT_QUOTES, "UTF-8");
                    $dateJeu = new DateTime($partie["date_affichage"]);
                    $dateTexte = $dateJeu->format("d/m/Y à H:i");
                    ?>
                    <article class="ligne-jeu">
                        <span class="pastille pastille-bleue"><?php echo $index + 1; ?></span>
                        <div>
                            <strong><?php echo $nomJeu; ?></strong>
                            <small>
                                <?php if ($partie["type"] === "cours"): ?>
                                    Partie en cours — <?php echo (int)$partie["enigmes_resolues"]; ?>/8 énigmes résolues
                                <?php else: ?>
                                    <?php echo ($partie["resultat"] === "victoire") ? "Victoire" : "Défaite"; ?>
                                    — <?php echo (int)$partie["enigmes_resolues"]; ?>/8 énigmes résolues
                                <?php endif; ?>
                                — <?php echo $dateTexte; ?>
                            </small>
                        </div>
                        <?php if ($partie["type"] === "cours"): ?>
                            <span class="etat etat-cours">En cours</span>
                        <?php elseif ($partie["resultat"] === "victoire"): ?>
                            <span class="etat etat-termine">Victoire</span>
                        <?php else: ?>
                            <span class="etat etat-nouveau">Défaite</span>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="carte-profil modification-mdp" id="mdp">
            <h2>Modifier mon mot de passe</h2>
            <p>Pour sécuriser votre compte, saisissez votre nouveau mot de passe.</p>

            <?php
            if (isset($_GET["error"])) {
                echo '<p style="color: red;">Erreur : ';
                if ($_GET["error"] == 1) {
                    echo "Les mots de passe ne correspondent pas.";
                } else {
                    echo "Une erreur est survenue lors de la modification.";
                }
                echo "</p>";
            }

            if (isset($_GET["success"]) && $_GET["success"] == 1) {
                echo '<p style="color: green;" id="confirmation">Mot de passe modifié avec succès !</p>';
            }
            ?>

            <form action="update_passwd.php" method="POST">
                <label for="nouveau-mdp">Nouveau mot de passe</label>
                <input id="nouveau-mdp" type="password" name="password" placeholder="Nouveau mot de passe" required>

                <label for="confirmation-mdp">Confirmer le nouveau mot de passe</label>
                <input id="confirmation-mdp" type="password" name="password_confirm" placeholder="Confirmer le mot de passe" required>

                <button class="bouton bouton-primaire bouton-large" type="submit">
                    Enregistrer les modifications
                </button>
            </form>
        </section>
    </div>
</main>

<footer>
    <p>SmartGames - SAE 3 BUT Informatique</p>
</footer>
</body>
</html>
