<?php

$pi=isset($_GET['c'])? $_GET['c']: "Ajouter";

switch($pi){
    case 'Ajouter': include("./fonctionnalites/modules/add.php"); break;
    case 'modifier': include("./fonctionnalites/modules/edit.php"); break;
    case 'Voir': include("./fonctionnalites/modules/view.php"); break;
    case 'Lister': include("./fonctionnalites/modules/list.php"); break;

    default :include('./fonctionnalites/pages-404.php'); break;

}

?>