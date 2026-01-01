
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("./fonctionnalites/inscription/add.php"); break;
                       case "Modifier": include("./fonctionnalites/inscription/edit.php"); break;
                       case "Lister": include("./fonctionnalites/inscription/list.php"); break;
                       case "Voir": include("./fonctionnalites/inscription/view.php"); break;
                       default :
                         include('./fonctionnalites/module/404.php');
                       
                   }
                   ?>
                 