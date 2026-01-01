
                   <?php 
                   $p=isset($_GET["page"])? $_GET["page"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("./fonctionnalites/liste/add.php"); break;
                       case "Modifier": include("./fonctionnalites/liste/edit.php"); break;
                       case "Lister": include("./fonctionnalites/listec/list.php"); break;
                       case "Voir": include("./fonctionnalites/liste/view.php"); break;
                       default :
                         include('./fonctionnalites/module/404.php');
                       
                   }
                   ?>
                 