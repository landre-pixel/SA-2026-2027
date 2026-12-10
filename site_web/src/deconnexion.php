<?php
session_start();
require("fonctions.php");

if (!empty($_SESSION["login"])) {
    $connexion = connecter("localhost", "sae26_user", "password");
    if ($connexion) {
        if (mysqli_select_db($connexion, "sae26")) {
            $sqlClear = "UPDATE users SET remember_token = NULL WHERE login_u = ?";
            $stmtClear = mysqli_prepare($connexion, $sqlClear);
            mysqli_stmt_bind_param($stmtClear, "s", $_SESSION["login"]);
            mysqli_stmt_execute($stmtClear);
            mysqli_stmt_close($stmtClear);
        }
        deconnecter($connexion);
    }
}

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), "", [
        "expires"  => time() - 42000,
        "path"     => $params["path"],
        "domain"   => $params["domain"],
        "secure"   => false,
        "httponly" => $params["httponly"],
        "samesite" => $params["samesite"] ?: "Lax",
    ]);
}
session_destroy();

setcookie("smartgames_remember", "", [
    "expires"  => time() - 3600,
    "path"     => "/",
    "secure"   => false,
    "httponly" => true,
    "samesite" => "Lax",
]);

header("Location: ../../index.php");
exit();
?>
