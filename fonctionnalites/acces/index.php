<?php
$pi=isset($_GET['c'])? $_GET['c']: "Ajouter";

switch($pi){
    case 'Ajouter': include('./fonctionnalites/acces/add.php'); break;
    case 'Modifier': include('./fonctionnalites/acces/edit.php'); break;
    case 'Lister': include('./fonctionnalites/acces/list.php'); break;
    case 'Voir': include('./fonctionnalites/acces/view.php'); break;
}

?>