<?php
$p=isset($_GET['app'])? $_GET['app']: 'Acceuil';

switch($p){
    case 'Acceuil': include('./partials/main.php'); break;
    case 'Modules': include('./fonctionnalites/modules/index.php'); break;
    case 'produit': include("./fonctionnalites/Produit/add.php"); break;
    case 'groupe': include("./fonctionnalites/groupe/index.php"); break;
    case 'acces': include("./fonctionnalites/Acces/index.php"); break;
    case 'utilisateurs': include("./fonctionnalites/utilisateurs/index.php"); break;
    case 'scolaires': include("./fonctionnalites/scolaires/index.php"); break;
    case 'Classes': include("./fonctionnalites/Classes/index.php"); break;
    case 'inscription': include("./fonctionnalites/inscription/index.php"); break;
    case 'cat': include("./fonctionnalites/cat/index.php"); break;
    case 'liste': include("./fonctionnalites/liste/index.php"); break;
    case 'eleves': include("./fonctionnalites/eleves/index.php"); break;
    case 'paiement': include("./fonctionnalites/paiement/index.php"); break;
    case 'interface': include("./fonctionnalites/interface/index.php"); break;
    case 'proffeseur': include("./fonctionnalites/proffeseur/index.php"); break;
    case 'ouverture': include("./fonctionnalites/ouverture/index.php"); break;
    
}
?>