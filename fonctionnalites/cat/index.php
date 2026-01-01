<?php

$pi=isset($_GET['c'])? $_GET['c']: "Ajouter";

switch($pi){
    case 'Ajouter': include("./fonctionnalites/cat/add.php"); break;
    case 'modifier': include("./fonctionnalites/cat/edit.php"); break;
    case 'Voir': include("./fonctionnalites/cat/view.php"); break;
    case 'Lister': include("./fonctionnalites/cat/list.php"); break;

    default :include('./fonctionnalites/pages-404.php'); break;

}

?>