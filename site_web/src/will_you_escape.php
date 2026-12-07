<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Will you escape ?</title>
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
        <a class="actif" href="../../index.php#jeux">Jeux</a>
        <a class="bouton bouton-secondaire" href="deconnexion.php">Déconnexion</a>
        <a class="bouton bouton-profil" href="profil.php">Profil</a>
    </nav>

</header>

<main>

    <h1 class="titre_jeu">Will you escape ?</h1>

    <div class="instructions">
        <p>
            Bienvenue dans <i>Will you escape ?</i> , vous venez de vous retrouvez enfermé dans l'IUT de Vélizy.<br>
            Le gardien est parti et a fermé la grille derrière lui MAIS il y a une clé cachée dans le campus...<br>
            Retrouvez la clé pour sortir, pour cela vous allez devoir résoudre les énigmes de chaque bâtiment.<br>
            Prêt(e), c'est parti!!
        </p>
    </div>

    <div class="chrono_and_status">
        <h2 id="chrono">Temps restant : 04 : 00</h2>
        <h2 id="status">Énigmes résolues : 0 </h2>
    </div>

    <div class="map_jeu1">
        <map name="map_de_jeu1">
            <area class="zones"
                  id="zone1"
                  shape="rect"
                  coords="241,90,275,243"
                  alt="zone1"/>

            <area class="zones"
                  id="zone2"
                  shape="rect"
                  coords="223,243,342,366"
                  alt="zone2"/>

            <area class="zones"
                  id="zone3"
                  shape="rect"
                  coords="344,87,695,270"
                  alt="zone3"/>

            <area class="zones"
                  id="zone4"
                  shape="rect"
                  coords="66,377,211,446"
                  alt="zone4"/>

            <area class="zones"
                  id="zone5"
                  shape="rect"
                  coords="458,329,641,413"
                  alt="zone5"/>

            <area class="zones"
                  id="zone6"
                  shape="circle"
                  coords="400,416,60"
                  alt="zone6"/>

            <area class="zones"
                  id="zone7"
                  shape="rect"
                  coords="511,456,668,502"
                  alt="zone7"/>

            <area class="zones"
                  id="zone8"
                  shape="rect"
                  coords="220,445,327,500"
                  alt="zone8"/>

        </map>
        <img usemap="#map_de_jeu1"
             class="img_map_jeu1"
             src="../img/jeu1_plan.png"
             alt="plan du jeu">

    </div>

    <dialog id="enigme">
        <h2>Énigme</h2>
        <p id="question"></p>
        <p id="chrono_enigme">Temps de l'énigme : 30 secondes</p>
        <form onsubmit="return false;">
            <label for="reponse">Votre réponse :</label>
            <input
                    type="text"
                    id="reponse"
                    placeholder="Entrez votre réponse">
            <button id="valider_reponse" type="button">Valider</button>
        </form>
    </dialog>
</main>

<footer>
    <p>SmartGames - SAE 3 BUT Informatique</p>
    <a href="../../index.php">Accueil</a>
</footer>

<script>
    /* ENIGMES */

    // empêche le joueur de refaire les énigmes déjà réussies
    let batimentsTermines = [];

    const batiments = {
        zone1: {
            nom: "Bâtiment 1",
            enigmes: [
                {
                    question: "Combien font 2 + 2 ?",
                    reponse: "4"
                },
                {
                    question: "Combien font 5 x 5 ?",
                    reponse: "25"
                }
            ]
        },
        zone2: {
            nom: "Bâtiment 2",
            enigmes: [
                {
                    question: "Combien y a-t-il de bits dans un octet ?",
                    reponse: "8"
                }
            ]
        },
        zone3: {
            nom: "Bâtiment 3",
            enigmes: [
                {
                    question: "Quel langage structure une page web ?",
                    reponse: "html"
                },
                {
                    question: "Quel langage permet de styliser une page web ?",
                    reponse: "css"
                }
            ]
        },
        zone4: {
            nom: "Bâtiment 4",
            enigmes: [
                {
                    question: "Quel langage structure une page web ?",
                    reponse: "html"
                },
                {
                    question: "Quel langage permet de styliser une page web ?",
                    reponse: "css"
                }
            ]
        },
        zone5: {
            nom: "Bâtiment 5",
            enigmes: [
                {
                    question: "Quel langage structure une page web ?",
                    reponse: "html"
                },
                {
                    question: "Quel langage permet de styliser une page web ?",
                    reponse: "css"
                }
            ]
        },
        zone6: {
            nom: "Bâtiment 6",
            enigmes: [
                {
                    question: "Quel langage structure une page web ?",
                    reponse: "html"
                },
                {
                    question: "Quel langage permet de styliser une page web ?",
                    reponse: "css"
                }
            ]
        },
        zone7: {
            nom: "Bâtiment 7",
            enigmes: [
                {
                    question: "Quel langage structure une page web ?",
                    reponse: "html"
                },
                {
                    question: "Quel langage permet de styliser une page web ?",
                    reponse: "css"
                }
            ]
        },
        zone8: {
            nom: "Bâtiment 8",
            enigmes: [
                {
                    question: "Quel langage structure une page web ?",
                    reponse: "html"
                },
                {
                    question: "Quel langage permet de styliser une page web ?",
                    reponse: "css"
                }
            ]
        }
    };

    /* GESTION DE LA PARTIE */
    // Temps global en secondes
    let tempsGlobal = 240;

    // Nombre total d'énigmes résolues
    let nombreEnigmesResolues = 0;

    // Nombre total d'énigmes
    let nombreEnigmesTotal = 0;

    // Etat de la partie
    let partieTerminee = false;

    /* GESTION DES ENIGMES */
    // Bâtiment actuellement ouvert
    let batimentActuel = null;

    // Indice de l'énigme actuellement affichée
    let indiceEnigme = 0;

    // Chronomètre global
    let intervalGlobal = null;

    /* INITIALISATION */
    function initialiserJeu() {
        // Calcul du nombre total d'énigmes
        nombreEnigmesTotal = 0;
        for (const id in batiments) {
            nombreEnigmesTotal += batiments[id].enigmes.length;
        }
        nombreEnigmesResolues = 0;
        tempsGlobal = 240;

        actualiserStatus();
        afficherChrono();
        demarrerChrono();
    }

    /* CHRONOMETRE GLOBAL */
    function demarrerChrono() {
        intervalGlobal = setInterval(() => {
            tempsGlobal--;
            afficherChrono();
            if (tempsGlobal <= 0) {
                perdrePartie();
            }
        }, 1000);
    }

    /* AFFICHAGE DU CHRONOMETRE */
    function afficherChrono() {
        const minutes = Math.floor(tempsGlobal / 60);
        const secondes = tempsGlobal % 60;
        document.getElementById("chrono").textContent =
            "Temps restant : " +
            String(minutes).padStart(2, "0") + " : " +
            String(secondes).padStart(2, "0");
    }


    /* OUVERTURE D'UN BATIMENT */
    function ouvrirBatiment(id) {
        if (partieTerminee) return;
        // Empêcher d'ouvrir un autre bâtiment lorsqu'une énigme est déjà ouverte
        if (batimentActuel !== null) return;
        if (batimentsTermines.includes(id)) {
            alert("Ce bâtiment a déjà été terminé, vous ne pouvez pas le refaire !");
            return;
        }
        batimentActuel = id;
        indiceEnigme = 0;
        afficherEnigme();
    }


    /* AFFICHAGE D'UNE ENIGME */
    function afficherEnigme() {
        const enigme =
            batiments[batimentActuel].enigmes[indiceEnigme];
        document.getElementById("question").textContent =
            enigme.question;
        document.getElementById("reponse").value = "";
        document.getElementById("enigme").showModal();
    }


    /* VERIFICATION DE LA REPONSE */
    function verifierReponse() {
        if (partieTerminee || batimentActuel === null) return;
        const enigme =
            batiments[batimentActuel].enigmes[indiceEnigme];
        const saisie = document.getElementById("reponse")
            .value.trim().toLowerCase();
        if (saisie === enigme.reponse.toLowerCase()) {
            nombreEnigmesResolues++;
            actualiserStatus();
            enigmeSuivante();
        } else {
            alert("Mauvaise réponse ! Réessayez.");
        }
    }


    /* PASSAGE A L'ENIGME SUIVANTE */
    function enigmeSuivante() {
        indiceEnigme++;
        const enigmesBatiment =
            batiments[batimentActuel].enigmes;
        if (indiceEnigme < enigmesBatiment.length) {
            afficherEnigme();
        } else {
            document.getElementById("enigme").close();
            batimentsTermines.push(batimentActuel);
            batimentActuel = null;
            verifierVictoire();
        }
    }

    /* ACTUALISATION DU STATUT */
    function actualiserStatus() {
        document.getElementById("status").textContent =
            "Énigmes résolues : " + nombreEnigmesResolues + " / " + nombreEnigmesTotal;
    }

    /* VERIFICATION DE LA VICTOIRE */
    function verifierVictoire() {
        if (nombreEnigmesResolues === nombreEnigmesTotal) {
            gagnerPartie();
        }
    }

    /* CAS 1 -> DEFAITE */
    function perdrePartie() {
        partieTerminee = true;
        clearInterval(intervalGlobal);
        document.getElementById("enigme").close();
        alert("Temps écoulé ! Vous avez perdu.");
    }


    /* CAS 2 -> VICTOIRE */
    function gagnerPartie() {
        partieTerminee = true;
        clearInterval(intervalGlobal);
        alert("Félicitations ! Vous avez trouvé la clé et gagné !");
    }

    /* GESTION DES CLICS */
    document.querySelectorAll(".zones").forEach(zone => {
        zone.addEventListener("click", (event) => {
            event.preventDefault();
            ouvrirBatiment(zone.id);
        });
    });
    document.getElementById("valider_reponse")
        .addEventListener("click", verifierReponse);

    /* LANCEMENT DU JEU */
    initialiserJeu();

</script>

</body>
</html>