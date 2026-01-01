
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("./fonctionnalites/paiement/add.php"); break;
                       case "Modifier": include("./fonctionnalites/paiement/edit.php"); break;
                       case "Lister": include("./fonctionnalites/paiement/list.php"); break;
                       case "Voir": include("./fonctionnalites/paiement/view.php"); break;
                       case "paie": include("./fonctionnalites/paiement/submit_paiement.php"); break;
                       default :
                         include('./fonctionnalites/module/404.php');
                       
                   }
                   ?>
                 