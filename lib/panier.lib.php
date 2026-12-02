<?php
function validerPanier($cnx, $chariot)
{
    return creer($cnx, "insert into panier values (null, ?, now())", [$chariot]);
}
