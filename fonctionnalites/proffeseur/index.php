
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("./fonctionnalites/proffeseur/add.php"); break;
                       case "Modifier": include("./fonctionnalites/proffeseur/edit.php"); break;
                       case "Lister": include("./fonctionnalites/proffeseur/list.php"); break;
                       case "Voir": include("./fonctionnalites/proffeseur/view.php"); break;
                       default :
                         include('./fonctionnalites/module/404.php');
                       
                   }
                   ?>
                 