
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Ajouter";
                   switch($p){
                    case "Ajouter": include("./fonctionnalites/eleves/add.php"); break;
                       case "Modifier": include("./fonctionnalites/eleves/edit.php"); break;
                       case "Lister": include("./fonctionnalites/eleves/list.php"); break;
                       case "Voir": include("./fonctionnalites/eleves/view.php"); break;
                       default :
                         include('./fonctionnalites/module/404.php');
                       
                   }
                   ?>
                 