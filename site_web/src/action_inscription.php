<?php
session_start();
if (
    !isset($_POST["captcha"]) || !isset($_SESSION["captcha_reponse"]) ||
    (int)$_POST["captcha"] !== (int)$_SESSION["captcha_reponse"]
) {
    unset($_SESSION["captcha_reponse"]);
    header("Location: inscription.php?error=captcha");
    exit();
}
unset($_SESSION["captcha_reponse"]);
require("fonctions.php");


if (isset($_POST["login"], $_POST["password"], $_POST["password_confirm"])) {
    $login = $_POST["login"];

    if (!filter_var($login,FILTER_VALIDATE_EMAIL)) {
        header("Location: inscription.php?error=caracteres");
        exit();
    }

    if (!preg_match("/^[a-zA-Z0-9!@#$%&*_-]{8,50}$/", $_POST["password"])) {
        header("Location: inscription.php?error=5");
        exit();
    }
    $password = md5($_POST["password"]);
    $password_confirm = md5($_POST["password_confirm"]);

    if ($password != $password_confirm) {
        header("Location: inscription.php?error=1");
        exit;
    } else {
        if ($login == "adminweb" || $login == "adminsys") {
            header("Location: inscription.php?error=2");
            exit;
        }

        $connexion = connecter("localhost", "sae26_user", "password");

        if ($connexion) {
            $base = 'sae26';
            $table = 'users';
            $db = mysqli_select_db($connexion, $base);

            if ($db) {
		$ip = $_SERVER["REMOTE_ADDR"] ?? "0.0.0.0";

                $sqlRate = "SELECT COUNT(*) AS total FROM tentatives_inscription WHERE ip_address = ? AND created_at >= (NOW() - INTERVAL 24 HOUR)";
                $stmtRate = mysqli_prepare($connexion, $sqlRate);
                mysqli_stmt_bind_param($stmtRate, "s", $ip);
                mysqli_stmt_execute($stmtRate);
                $resRate = mysqli_stmt_get_result($stmtRate);
                $rowRate = mysqli_fetch_assoc($resRate);
                $nbTentatives = (int) ($rowRate["total"] ?? 0);
                mysqli_stmt_close($stmtRate);

                if ($nbTentatives >= 3) {
                    deconnecter($connexion);
                    header("Location: inscription.php?error=6");
                    exit;
                }

                $sqlInsertIp = "INSERT INTO tentatives_inscription (ip_address) VALUES (?)";
                $stmtIp = mysqli_prepare($connexion, $sqlInsertIp);
                mysqli_stmt_bind_param($stmtIp, "s", $ip);
                mysqli_stmt_execute($stmtIp);
                mysqli_stmt_close($stmtIp);
                $sql = "SELECT * FROM $table WHERE login_u = ?";
                $stmt = mysqli_prepare($connexion, $sql);
                mysqli_stmt_bind_param($stmt, "s", $login);
                mysqli_stmt_execute($stmt);

                $resultat = mysqli_stmt_get_result($stmt);

                if (mysqli_num_rows($resultat) > 0) {
                    mysqli_stmt_close($stmt);
                    deconnecter($connexion);
                    header("Location: inscription.php?error=2");
                    exit;
                } else {
                    mysqli_stmt_close($stmt);

                    $role = "joueur";

                    $sql2 = "INSERT INTO $table (login_u, passwd, role) VALUES (?, ?, ?)";
                    $stmt2 = mysqli_prepare($connexion, $sql2);
                    mysqli_stmt_bind_param($stmt2, "sss", $login, $password, $role);
                    $resultat2 = mysqli_stmt_execute($stmt2);

                    if ($resultat2) {
                        session_regenerate_id(true);

                        $_SESSION["login"] = $login;
                        $_SESSION["role"] = $role;
                        $_SESSION["id_u"] = (int)mysqli_insert_id($connexion);

                        // Associe la tentative d'inscription réussie au compte créé.
                        $sqlTentative = "UPDATE tentatives_inscription
                                         SET id_u = ?
                                         WHERE ip_address = ? AND id_u IS NULL
                                         ORDER BY id_t DESC
                                         LIMIT 1";
                        $stmtTentative = mysqli_prepare($connexion, $sqlTentative);
                        mysqli_stmt_bind_param($stmtTentative, "is", $_SESSION["id_u"], $ip);
                        mysqli_stmt_execute($stmtTentative);
                        mysqli_stmt_close($stmtTentative);

                        mysqli_stmt_close($stmt2);
                        deconnecter($connexion);

                        header("Location: profil.php");
                        exit;
                    } else {
                        mysqli_stmt_close($stmt2);
                        deconnecter($connexion);
                        header("Location: inscription.php?error=3");
                        exit;
                    }
                }
            } else {
                deconnecter($connexion);
                header("Location: inscription.php?error=3");
                exit;
            }
        } else {
            header("Location: inscription.php?error=3");
            exit;
        }
    }
} else {
    header("Location: inscription.php?error=4");
    exit;
}
?>
