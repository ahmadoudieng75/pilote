
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("./fonctionnalites/utilisateurs/add.php"); break;
                       case "Modifier": include("./fonctionnalites/utilisateurs/edit.php"); break;
                       case "Lister": include("./fonctionnalites/utilisateurs/list.php"); break;
                       case "Voir": include("./fonctionnalites/utilisateurs/view.php"); break;
                       default :
                         include("./fonctionnalites/module/404.php");
                       
                   }
                   ?>
                 