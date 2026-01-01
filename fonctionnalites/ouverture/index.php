
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("./fonctionnalites/ouverture/add.php"); break;
                       case "Modifier": include("./fonctionnalites/ouverture/edit.php"); break;
                       case "Lister": include("./fonctionnalites/ouverture/list.php"); break;
                       case "Voir": include("./fonctionnalites/ouverture/view.php"); break;
                       default :
                         include('./fonctionnalites/module/404.php');
                       
                   }
                   ?>
                 