
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("./fonctionnalites/interface/add.php"); break;
                       case "Modifier": include("./fonctionnalites/interface/edit.php"); break;
                       case "Lister": include("./fonctionnalites/interface/list.php"); break;
                       case "Voir": include("./fonctionnalites/interface/view.php"); break;
                       default :
                         include('./fonctionnalites/module/404.php');
                       
                   }
                   ?>
                 