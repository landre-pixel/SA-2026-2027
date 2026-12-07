<?php


session_start();

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["login"])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Non connecté"]);
    exit();
}

require("fonctions.php");

$connexion = connecter("localhost", "sae26_user", "password");
mysqli_select_db($connexion, "sae26");

$login = $_SESSION["login"];
$jeu = "Will you escape";
$action = $_POST["action"] ?? "";

$enigmes = max(0, min(8, (int)($_POST["enigmes_resolues"] ?? 0)));
$temps = max(0, min(240, (int)($_POST["temps_restant"] ?? 0)));

if ($action === "sauvegarder") {

    $sql = "INSERT INTO parties_en_cours
            (login, jeu, enigmes_resolues, temps_restant)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            enigmes_resolues = VALUES(enigmes_resolues),
            temps_restant = VALUES(temps_restant)";

    $stmt = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($stmt, "ssii", $login, $jeu, $enigmes, $temps);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

} elseif ($action === "terminer") {

    $resultat = $_POST["resultat"] ?? "";

    if (!in_array($resultat, ["victoire", "defaite"], true)) {
        http_response_code(400);
        echo json_encode(["success" => false]);
        deconnecter($connexion);
        exit();
    }

    mysqli_begin_transaction($connexion);

    $sql = "INSERT INTO resultats_jeux
            (login, jeu, resultat, enigmes_resolues, temps_restant)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $login,
        $jeu,
        $resultat,
        $enigmes,
        $temps
    );

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($success) {
        $sql = "DELETE FROM parties_en_cours
                WHERE login = ? AND jeu = ?";

        $stmt = mysqli_prepare($connexion, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $login, $jeu);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    if ($success) {
        mysqli_commit($connexion);
    } else {
        mysqli_rollback($connexion);
    }

} else {
    http_response_code(400);
    $success = false;
}

deconnecter($connexion);

echo json_encode(["success" => (bool)$success]);
