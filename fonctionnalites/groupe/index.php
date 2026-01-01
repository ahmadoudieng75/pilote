<?php
$pi=isset($_GET['c'])? $_GET['c']: "Ajouter";

switch($pi){
    case 'Ajouter': include('./fonctionnalites/groupe/add.php'); break;
    case 'Lister': include('./fonctionnalites/groupe/list.php'); break;


}

?>