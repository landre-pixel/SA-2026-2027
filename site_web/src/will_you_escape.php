
<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: connexion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Will you escape ?</title>
    <link rel="stylesheet" href="../css/style.css">
    <script>
        window.MathJax = {
            tex: {inlineMath: [['\\(', '\\)']], displayMath: [['\\[', '\\]']]}, startup: {typeset: false}};
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <script>
        const mathJaxReady = new Promise(resolve => {
            const scriptMathJax = document.querySelector('script[src*="tex-mml-chtml.js"]');

            if (window.MathJax && window.MathJax.typesetPromise) {
                resolve();
            } else if (scriptMathJax) {
                scriptMathJax.addEventListener("load", resolve, { once: true });
                scriptMathJax.addEventListener("error", () => {
                    console.error("Impossible de charger MathJax.");
                }, { once: true });
            }
        });
    </script>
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
            Bienvenue dans <i>Will you escape ?</i>, vous venez de vous retrouver enfermé dans l'IUT de Vélizy.<br>
            Le gardien est parti et a fermé la grille derrière lui MAIS il y a une clé cachée dans le campus...<br>
            Retrouvez la clé pour sortir, pour cela vous allez devoir résoudre les énigmes de chaque bâtiment.<br>
            Prêt(e), c'est parti !!
        </p>
    </div>

    <div class="chrono_and_status">
        <h2 id="chrono">Temps restant : 04 : 00</h2>
        <h2 id="status">Énigmes résolues : <span id="compteur-enigmes">0 / 8</span></h2>
    </div>

    <div class="map_jeu1">
        <img class="img_map_jeu1" src="../img/jeu1_plan.png" alt="Plan du campus">
        <svg class="zones_svg" viewBox="0 0 873 556" preserveAspectRatio="none">
            <polygon class="zones" id="zone1" points="235,94 286,94 286,253 235,253"/>
            <polygon class="zones" id="zone2" points="232,254 360,255 359,383 281,382 280,294 232,292"/>
            <polygon class="zones" id="zone3" points="360,90 723,90 725,285 362,285"/>
            <polygon class="zones" id="zone4" points="70,393 226,394 226,465 70,465"/>
            <polygon class="zones" id="zone5" points="480,333 622,337 622,378 673,382 670,430 533,428 533,396 480,394"/>
            <ellipse class="zones" id="zone6" cx="417" cy="434" rx="62" ry="55"/>
            <polygon class="zones" id="zone7" points="350,475 700,479 700,521 350,521"/>
            <polygon class="zones" id="zone8" points="224,469 341,475 341,520 224,520"/>
        </svg>
    </div>

    <dialog id="enigme">
        <h2>Énigme</h2>
        <p id="question"></p>
        <p id="feedback-reponse" role="status" aria-live="polite"></p>
        <form onsubmit="return false;">
            <label for="reponse">Votre réponse :</label>
            <input type="text" id="reponse" placeholder="Entrez votre réponse" autocomplete="off">
            <button id="valider_reponse" type="button">Valider</button>
        </form>
    </dialog>

    <dialog id="deja_fait">
        <h2>Attention !</h2>
        <p>Vous avez déjà fait ce bâtiment, vous ne pouvez pas le refaire !</p>
        <button id="retour_au_jeu" type="button">Retour</button>
    </dialog>

    <dialog id="mauvaise_reponse">
        <h2>Mauvaise réponse !</h2>
        <p>Retente ta chance !</p>
        <button id="nouvelle_tentative" type="button">Retour</button>
    </dialog>

    <div id="ecran-fin" class="ecran-fin">
        <div class="contenu-fin">
            <h1 id="titre-fin">Fin de partie</h1>
            <p id="message-fin"></p>
            <p id="score-fin"></p>
            <a href="../../index.php" class="bouton bouton-primaire">Retour à l'accueil</a>
        </div>
    </div>
</main>

<footer>
    <p>SmartGames - SAE 3 BUT Informatique</p>
    <a href="../../index.php">Accueil</a>
</footer>

<script>
    const loginJoueur = <?= json_encode($_SESSION["login"]) ?>;

    const batiments = {
        zone1:{nom:"Bâtiment 1",enigmes:[{question:"Résoudre \\(e^{2x-1}=e^3\\). Donner la valeur de x.",reponse:"2"}]},
        zone2:{nom:"Bâtiment 2",enigmes:[{question:"Résoudre \\((x+2)\\times\\ln(x)=0\\). Donner la solution.",reponse:"1"}]},
        zone3:{nom:"Bâtiment 3",enigmes:[{question:"Résoudre \\(2^x=256\\). Donner la valeur de x.",reponse:"8"}]},
        zone4:{nom:"Bâtiment 4",enigmes:[{question:"Soit \\(f(x)=8x^2+13\\). Calculer \\(f'(2)\\).",reponse:"32"}]},
        zone5:{nom:"Bâtiment 5",enigmes:[{question:"Trouver le nombre suivant : 1, 1, 2, 3, 5, 8, 13, ?",reponse:"21"}]},
        zone6:{nom:"Bâtiment 6",enigmes:[{question:"Résoudre \\(4x-5=33\\). Donner la valeur de x.",reponse:["9,5","9.5","9.50","9,50"]}]},
        zone7:{nom:"Bâtiment 7",enigmes:[{question:"Résoudre \\((3x-9)(2x+18)=0\\). Donner les deux solutions séparées par 'et'.",reponse:"3 et -9"}]},
        zone8:{nom:"Bâtiment 8",enigmes:[{question:"Calculer \\(15\\%\\) de 80.",reponse:"12"}]}
    };

    // Une sauvegarde distincte pour chaque compte connecté.
    const CLE_SAUVEGARDE = "willYouEscapeSave_" + loginJoueur;

    // Supprime l'ancienne sauvegarde commune, qui pouvait être partagée entre les comptes.
    localStorage.removeItem("willYouEscapeSave");
    let sauvegarde = null;
    try {
        sauvegarde = JSON.parse(localStorage.getItem(CLE_SAUVEGARDE) || "null");
    } catch (erreur) {
        sauvegarde = null;
    }
    if (!sauvegarde || typeof sauvegarde !== "object") {
        sauvegarde = {tempsGlobal:240,batimentsTermines:[]};
    }

    let batimentsTermines = Array.isArray(sauvegarde.batimentsTermines)
        ? sauvegarde.batimentsTermines.filter(id => batiments[id]) : [];
    let tempsGlobal = Number.isFinite(Number(sauvegarde.tempsGlobal))
        ? Math.max(0,Math.min(240,Number(sauvegarde.tempsGlobal))) : 240;

    let nombreEnigmesResolues = 0;
    let nombreEnigmesTotal = 0;
    let partieTerminee = false;
    let batimentActuel = null;
    let indiceEnigme = 0;
    let intervalGlobal = null;

    function sauvegarderPartie() {
        const donnees = {tempsGlobal,batimentsTermines};
        localStorage.setItem(CLE_SAUVEGARDE,JSON.stringify(donnees));

        if (!partieTerminee) {
            const formulaire = new URLSearchParams({
                action:"sauvegarder",
                enigmes_resolues:nombreEnigmesResolues,
                temps_restant:tempsGlobal
            });
            fetch("enregistrer_resultat.php",{
                method:"POST",
                headers:{"Content-Type":"application/x-www-form-urlencoded"},
                body:formulaire
            }).catch(erreur => console.error("Erreur de sauvegarde serveur :",erreur));
        }
    }

    function initialiserJeu() {
        nombreEnigmesTotal = Object.values(batiments)
            .reduce((total,batiment) => total + batiment.enigmes.length,0);

        nombreEnigmesResolues = batimentsTermines
            .reduce((total,id) => total + batiments[id].enigmes.length,0);

        actualiserStatus();
        afficherChrono();

        if (tempsGlobal <= 0) {
            perdrePartie();
            return;
        }
        demarrerChrono();
        sauvegarderPartie();
    }

    function demarrerChrono() {
        clearInterval(intervalGlobal);
        intervalGlobal = setInterval(() => {
            if (partieTerminee) return;
            tempsGlobal--;
            afficherChrono();

            localStorage.setItem(CLE_SAUVEGARDE,JSON.stringify({
                tempsGlobal,batimentsTermines
            }));

            if (tempsGlobal % 10 === 0) sauvegarderPartie();

            if (tempsGlobal <= 0) {
                tempsGlobal = 0;
                afficherChrono();
                perdrePartie();
            }
        },1000);
    }

    function afficherChrono() {
        const minutes = Math.floor(tempsGlobal / 60);
        const secondes = tempsGlobal % 60;
        document.getElementById("chrono").textContent =
            "Temps restant : " + String(minutes).padStart(2,"0") +
            " : " + String(secondes).padStart(2,"0");
    }

    function actualiserBatimentsTermines() {
        document.querySelectorAll(".zones").forEach(zone => {
            const termine = batimentsTermines.includes(zone.id);
            zone.classList.toggle("termine", termine);
            zone.setAttribute("aria-label", termine
                ? "Bâtiment déjà réussi"
                : "Bâtiment à résoudre");
        });
    }

    function ouvrirBatiment(id) {
        if (partieTerminee || batimentActuel !== null) return;
        if (batimentsTermines.includes(id)) {
            document.getElementById("deja_fait").showModal();
            return;
        }
        batimentActuel = id;
        indiceEnigme = 0;
        afficherEnigme();
    }

    function afficherEnigme() {
        const enigme = batiments[batimentActuel].enigmes[indiceEnigme];
        const questionElement = document.getElementById("question");
        questionElement.textContent = enigme.question;
        document.getElementById("reponse").value = "";
        document.getElementById("reponse").disabled = false;
        document.getElementById("valider_reponse").disabled = false;
        const feedback = document.getElementById("feedback-reponse");
        feedback.textContent = "";
        feedback.className = "";
        document.getElementById("enigme").showModal();
        document.getElementById("reponse").focus();

        mathJaxReady.then(() => {
            if (window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetClear([questionElement]);
                return MathJax.typesetPromise([questionElement]);
            }
        }).catch(erreur => console.error("Erreur MathJax :", erreur));
    }

    function verifierReponse() {
        if (partieTerminee || batimentActuel === null) return;
        const enigme = batiments[batimentActuel].enigmes[indiceEnigme];
        const saisie = document.getElementById("reponse").value
            .trim()
            .toLowerCase()
            .replace(",", ".");

        const bonnesReponses = Array.isArray(enigme.reponse)
            ? enigme.reponse
            : [enigme.reponse];

        const reponseCorrecte = saisie !== "" && bonnesReponses.some(reponse =>
            String(reponse).trim().toLowerCase().replace(",", ".") === saisie
        );

        if (reponseCorrecte) {
            const feedback = document.getElementById("feedback-reponse");
            feedback.textContent = "Bien joué !";
            feedback.className = "feedback-reussite";

            document.getElementById("reponse").disabled = true;
            document.getElementById("valider_reponse").disabled = true;

            nombreEnigmesResolues++;
            actualiserStatus();

            // Laisse le temps de lire le message avant de passer à la suite.
            setTimeout(() => {
                if (partieTerminee) return;
                enigmeSuivante();
            }, 800);
        } else {
            document.getElementById("mauvaise_reponse").showModal();
        }
    }

    function enigmeSuivante() {
        indiceEnigme++;
        const enigmesBatiment = batiments[batimentActuel].enigmes;

        if (indiceEnigme < enigmesBatiment.length) {
            afficherEnigme();
        } else {
            document.getElementById("enigme").close();
            batimentsTermines.push(batimentActuel);
            actualiserBatimentsTermines();
            batimentActuel = null;
            sauvegarderPartie();
            verifierVictoire();
        }
    }

    function actualiserStatus() {
        document.getElementById("compteur-enigmes").textContent =
            nombreEnigmesResolues + " / " + nombreEnigmesTotal;
    }

    function verifierVictoire() {
        if (nombreEnigmesResolues === nombreEnigmesTotal) gagnerPartie();
    }

    function terminerPartie(resultat) {
        if (partieTerminee) return;
        partieTerminee = true;
        clearInterval(intervalGlobal);
        document.getElementById("enigme").close();

        const ecran = document.getElementById("ecran-fin");
        const titre = document.getElementById("titre-fin");
        const message = document.getElementById("message-fin");
        const score = document.getElementById("score-fin");

        if (resultat === "victoire") {
            ecran.classList.add("victoire");
            titre.textContent = "VICTOIRE !";
            message.textContent = "Félicitations ! Tu as trouvé la clé et réussi à t'échapper !";
        } else {
            ecran.classList.add("defaite");
            titre.textContent = "GAME OVER";
            message.textContent = "Le temps est écoulé ! Tu n'as pas réussi à t'échapper.";
        }

        score.textContent = "Énigmes résolues : " +
            nombreEnigmesResolues + " / " + nombreEnigmesTotal;
        ecran.style.display = "flex";

        const formulaire = new URLSearchParams({
            action:"terminer",
            resultat,
            enigmes_resolues:nombreEnigmesResolues,
            temps_restant:tempsGlobal
        });

        fetch("enregistrer_resultat.php",{
            method:"POST",
            headers:{"Content-Type":"application/x-www-form-urlencoded"},
            body:formulaire
        })
            .then(reponse => {
                if (!reponse.ok) throw new Error("Erreur lors de l'enregistrement du résultat");
                return reponse.json();
            })
            .then(donnees => {
                if (!donnees.success) console.error("Le résultat n'a pas été enregistré.");
            })
            .catch(erreur => console.error(erreur))
            .finally(() => {
                localStorage.removeItem(CLE_SAUVEGARDE);
                localStorage.removeItem("tempsGlobal");
            });
    }

    function perdrePartie(){terminerPartie("defaite");}
    function gagnerPartie(){terminerPartie("victoire");}

    actualiserBatimentsTermines();

    document.querySelectorAll(".zones").forEach(zone => {
        zone.addEventListener("click",event => {
            event.preventDefault();
            ouvrirBatiment(zone.id);
        });
    });

    document.getElementById("valider_reponse").addEventListener("click",verifierReponse);
    document.getElementById("reponse").addEventListener("keydown",event => {
        if (event.key === "Enter") {
            event.preventDefault();
            verifierReponse();
        }
    });

    document.getElementById("enigme").addEventListener("cancel",() => {
        batimentActuel = null;
        indiceEnigme = 0;
    });

    document.getElementById("enigme").addEventListener("click",function(event) {
        if (event.target === this) {
            this.close();
            batimentActuel = null;
            indiceEnigme = 0;
        }
    });

    document.querySelectorAll('a[href="../../index.php"],a[href="../../index.php#jeux"]').forEach(lien => {
        lien.addEventListener("click",event => {
            if (partieTerminee) return;
            const confirmation = confirm(
                "Vous nous quittez déjà ? Votre partie sera sauvegardée. Voulez-vous vraiment quitter ?"
            );
            if (!confirmation) {
                event.preventDefault();
            } else {
                sauvegarderPartie();
            }
        });
    });

    document.getElementById("retour_au_jeu").addEventListener("click", () => {
        document.getElementById("deja_fait").close();
    });

    document.getElementById("nouvelle_tentative").addEventListener("click", () => {
        document.getElementById("mauvaise_reponse").close();
        document.getElementById("reponse").focus();
    });

    initialiserJeu();
</script>
</body>
</html>