<?php

/**
 * Gère l'identifiant du panier dans la session d'utilisateur.
 * @param object $cnx Objet de connexion BD.
 * @return int L'identifiant du panier.
 * 
 */
function validerPanierSession($cnx)
{
    if (!isset($_SESSION['idPanier'])) {
        $idPanier = 0;

        if (isset($_COOKIE['teetim-panier'])) {
            $numeroPanier = $_COOKIE['teetim-panier'];

            $idPanier = obtenirIdPanier($cnx, $numeroPanier);
        }

        if ($idPanier === 0) {
            $numeroPanier = uniqid('teetim', true); // Chaine de 29 caractères
            setcookie('teetim-panier', $numeroPanier, time() + 365 * 24 * 3600);
            $idPanier = creerPanier($cnx, $numeroPanier);
        }

        // Stocker le id du panier dans la *session utilisateur* (PHP)
        $_SESSION['idPanier'] = $idPanier;
    }

    return $idPanier;
}

function obtenirIdPanier($cnx, $numeroPanier)
{
    $resultat = lire($cnx, "select id from panier where code = ?", [$numeroPanier]);
    if (count($resultat) > 0) {
        return $resultat[0]->id;
    }
    return 0;
}

function creerPanier($cnx, $chariot)
{
    return creer($cnx, "insert into panier values (null, ?, now())", [$chariot]);
}

// // Créer un nouveau chariot et l'attribuer au navigateur Web (cookie)

// $codeChariot = uniqid("", true);

// // Sauvegarder le code unique dans la BD
// $idPanier = creerPanier($cnx, $codeChariot);
// echo "Id du panier inséré : $idPanier";


// // Sauvegarder le code unique dans la jarre de témoins HTTP du browser
// setcookie("teetim-chariot", $codeChariot, time() + 365 * 24 * 3600);
