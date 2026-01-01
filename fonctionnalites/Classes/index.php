
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("./fonctionnalites/Classes/add.php"); break;
                       case "Modifier": include("../fonctionnalites/Classes/edit.php"); break;
                       case "Lister": include("./fonctionnalites/Classes/list.php"); break;
                       case "Voir": include("./fonctionnalites/Classes/view.php"); break;
                       default :
                         include('./fonctionnalites/module/404.php');
                       
                   }
                   ?>
                 