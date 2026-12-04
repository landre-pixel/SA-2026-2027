<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Will you escape ?</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
<header class="entete">
    <a class="logo" href="../../../index.php">
        <img class="logo-image" src="../../img/logo.png" alt="Logo SmartGames">
        <span>SmartGames</span>
    </a>

    <nav>
        <a href="../../../index.php">Accueil</a>
        <a class="actif" href="../jeux.php">Jeux</a>
        <a class="bouton bouton-secondaire" href="../connexion.php">Déconnexion</a>
        <a class="bouton bouton-profil" href="../profil.php">Profil</a>
    </nav>

</header>
<main>
    <h1 class="titre_jeu"> Will you escape ? </h1>
    <div class="instructions">
        <p>
            Bienvenue dans <i>Will you escape ?</i> , vous venez de vous retrouvez enfermé dans l'IUT de Vélizy.</br>
            Le gardien est parti et a fermé la grille derrière lui MAIS il y a une clé cachée dans le campus...</br>
            Retrouvez la clé pour sortir, pour cela vous allez devoir résoudre les énigmes de chaque bâtiment.</br>
            Prêt(e), c'est parti!!
        </p>
    </div>
    <div class="chrono_and_status">
        <h1 id="chrono">temps restant
        <span>04 : 00</span>
        </h1>
        <h1 id="status">énigmes résolues : 0</h1>
    </div>
    <script>
        // gestion du temps globale
        document.getElementById("chrono").textContent = "00 : 00"
        setInterval(function(){
            if(minutes == 0 && secondes == 1) {
                document.getElementById("chrono").textContent = "00 : 00"
            }
            else{
                secondes--;
                if (secondes == 0){
                    minutes--;
                    secondes == 60
                    if (minutes == 0) {
                        minutes = minutes

                    }
                }
            }
            if (minutes.toString().length == 1) {
                minutes = "0" + minutes;
            } if (secondes.toString().length == 1) {
                secondes = "0" + secondes;
            }
            document.getElementById("counter").textContent = minutes + ":" + secondes;
        }
        }, 1000)
    </script>
    <div class="map_jeu1">
        <map name="map_de_jeu1">
            <area class="zones"
                  id="zone1"
                  shape="rect"
                  coords="241,90,275,243"
                  href="will_you_escape.php?id=zone1"
                  alt="zone1"/>

            <area class="zones"
                  id="zone2"
                  shape="rect"
                  coords="223,243,342,366"
                  href="will_you_escape.php?id=zone2"
                  alt="zone2"/>

            <area class="zones"
                  id="zone3"
                  shape="rect"
                  coords="344,87,695,270"
                  href="will_you_escape.php?id=zone3"
                  alt="zone3"/>

            <area class="zones"
                  id="zone4"
                  shape="rect"
                  coords="66,377,211,446"
                  href="will_you_escape.php?id=zone4"
                  alt="zone4"/>

            <area class="zones"
                  id="zone5"
                  shape="rect"
                  coords="458,329,641,413"
                  href="will_you_escape.php?id=zone5"
                  alt="zone5"/>

            <area class="zones"
                  id="zone6"
                  shape="circle"
                  coords="400,416,60"
                  href="will_you_escape.php?id=zone6"
                  alt="zone6"/>

            <area class="zones"
                  id="zone7"
                  shape="rect"
                  coords="511,456,668,502"
                  href="will_you_escape.php?id=zone7"
                  alt="zone7"/>

            <area class="zones"
                  id="zone8"
                  shape="rect"
                  coords="220,445,327,500"
                  href="will_you_escape.php?id=zone8"
                  alt="zone8"/>

        </map>
        <img usemap="#map_de_jeu1"
             class="img_map_jeu1"
             src="../../img/jeu1_plan.webp"
             alt="plan du jeu">

        <div class="enigmes">
            <dialog id="enigme1">
                <h2>Énigme 1</h2>
                <p id="question1">2 + 2 =</p>
                    <form method="get">
                        <div>
                            <label for="reponse">Réponse :</label>
                            <input type="text" id="reponse" name="reponse">
                        </div>
                    </form>
                <button id="fermer_enigme1" type="button">Fermer</button>
                <script>
                    const zone1 = document.getElementById("zone1");
                    const enigme1 = document.getElementById("enigme1")
                    const fermer_enigme1 = document.getElementById("fermer_enigme1")

                    zone1.addEventListener("click", () => {
                        enigme1.shadowModal();
                    })
                    fermer_enigme1.addEventListener("click", () => {
                        enigme1.close();
                    })
                </script>
            </dialog>
        </div>

        <?php
        if(isset($_GET['id'])){
            if($_GET['id'] == "zone1"){}
            if($_GET['id'] == "zone2"){}
            if($_GET['id'] == "zone3"){}
            if($_GET['id'] == "zone4"){}
            if($_GET['id'] == "zone5"){}
            if($_GET['id'] == "zone6"){}
            if($_GET['id'] == "zone7"){}
            if($_GET['id'] == "zone8"){}
        }
        ?>

    </div>
</main>

<footer>

    <p>SmartGames - SAE 3 BUT Informatique</p>
    <a href="../../../index.php">Accueil</a>

</footer>
</body>
</html>