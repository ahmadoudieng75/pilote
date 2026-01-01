
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Lister";
                   switch($p){
                       case "Ajouter": include("./fonctionnalites/scolaires/add.php"); break;
                       case "Modifier": include("./fonctionnalites/scolaires/edit.php"); break;
                       case "Lister": include("./fonctionnalites/scolaires/list.php"); break;
                       case "Voir": include("./fonctionnalites/scolaires/view.php"); break;
                       default :
                         include('./fonctionnalites/module/404.php');
                       
                   }
                   ?>
                 