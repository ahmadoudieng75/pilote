<?php




if(isset($_POST['valider2'])){



$nom=$_POST['nom_module'];
$captions=$_POST['diminutif'];
$details=trim(htmlentities($_POST['detail']));
$date= date('y/m/d h:i:s');
$error=[];

$req1="SELECT * FROM module where id='".$ids."'";
$s1=$bdd->query($req1);
$row=$s1->rowCount();
if($row!=0){

    $line=$s1->fetch(PDO::FETCH_ASSOC);
    extract($line);
    $nom_module1=$line['nom_module'];
    $captions1=$line['diminutif'];
  if($nom==$nom_module1){
          if($captions==$captions1){
              $maj1="UPDATE module SET detail='".$details."' where id='".$ids."' ";
              $exe3=$bdd->query($maj1);

              $success="Modification Reussie";
          }
          else if($captions!=$captions1){
              $vr="SELECT * FROM module where diminutif='".$captions."'";
              $exe=$bdd->query($vr);
              $row2=$exe->rowCount();
              if($row2==0){
                $maj2="UPDATE module SET detail='".$details."',diminutif='".$captions."' where id='".$ids."' ";
                $exe4=$bdd->query($maj2);
                $success="Modification Reussie";
              }
              else if($row2!=0){
        
                $error[]="le caption deja existant";
              }

          }
  }

  elseif($nom!=$nom_module1){
   if($captions==$captions1){
    $ver1="SELECT * FROM module where nom_module='".$nom."' and id<>'".$ids."' ";
    $exe5=$bdd->query($ver1);
    $row3=$exe5->rowCount();
    if($row3!=0){

      $error[]="le nom deja existant";
    }
    else if($row3==0){
      
      $dossier='./fonctionnalites/'.$nom_module1;
      $dossier1='./fonctionnalites/'.$nom;
      if(is_dir($dossier)){
       
        rename($dossier,$dossier1);
      }
     $fichier='./exe/add/add_'.$nom_module1.'.php';
     $fichier1='./exe/add/submit_'.$nom.'.php';
      if(file_exists($fichier)){
        rename($fichier,$fichier1);
      }
     
    $fichier_edit='./exe/edit/edit_'.$nom_module1.'.php';
    $fichier1_edit='./exe/edit/edit_'.$nom.'.php';
    if(file_exists($fichier_edit)){
      rename($fichier_edit,$fichier1_edit);
    }

    $fichier_delete='./exe/delete/delete_'.$nom_module1.'.php';
    $fichier1_delete='./exe/delete/delete_'.$nom.'.php';
    if(file_exists($fichier_delete)){
      rename($fichier_delete,$fichier1_delete);
    }

    $fichier_state='./exe/state/state_'.$nom_module1.'.php';
    $fichier1_state='./exe/state/state_'.$nom.'.php';
    if(file_exists($fichier_state)){
      rename($fichier_state,$fichier1_state);
    }

    $texte='
                   <?php 
                   $p=isset($_GET["app"])? $_GET["app"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("'.$dossier1.'/add.php"); break;
                       case "Modifier": include("'.$dossier1.'/edit.php"); break;
                       case "delete": include("'.$dossier1.'/delete.php"); break;
                       case "view": include("'.$dossier1.'/view.php"); break;
                   }
                   ?>
                 ';
     $file=fopen($dossier1.'/index.php',"w+");
      fwrite($file,$texte);
      fclose($file);

      $url="./?app=".$nom
      ;
      $up="UPDATE module SET nom_module='".$nom."',diminutif='".$captions."',detail='".$details."',url='".$url."',nom_dossier='".$dossier1."' where id='".$ids."'";
      $maj10=$bdd->query($up);
  
      $success="Mise a jour reussi";


    }
  }
  elseif($captions!=$captions1){
    $vr4="SELECT * FROM module where diminutif='".$captions."'and id<>'".$ids."'";
$exe8=$bdd->query($vr4);
$row20=$exe8->rowCount();
if($row20!=0){

  $success="Mise a jour reussi";
}
else if($row20==0){
  $dossier='./fonctionnalites/'.$nom_module1;
      $dossier1='./fonctionnalites/'.$nom;
      if(is_dir($dossier)){
       
        rename($dossier,$dossier1);
      }
     $fichier='./exe/add/add_'.$nom_module1.'.php';
     $fichier1='./exe/add/submit_'.$nom.'.php';
      if(file_exists($fichier)){
        rename($fichier,$fichier1);
      }
     
    $fichier_edit='./exe/edit/update_'.$nom_module1.'.php';
    $fichier1_edit='./exe/edit/update_'.$nom.'.php';
    if(file_exists($fichier_edit)){
      rename($fichier_edit,$fichier1_edit);
    }

    $fichier_delete='../../exe/delete/delete_'.$nom_module1.'.php';
    $fichier1_delete='../../exe/delete/delete_'.$nom.'.php';
    if(file_exists($fichier_delete)){
      rename($fichier_delete,$fichier1_delete);
    }

    $fichier_state='../../exe/state/state_'.$nom_module1.'.php';
    $fichier1_state='../../exe/state/state_'.$nom.'.php';
    if(file_exists($fichier_state)){
      rename($fichier_state,$fichier1_state);
    }

    $texte='
                   <?php 
                   $p=isset($_GET["app"])? $_GET["app"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("'.$dossier1.'/add.php"); break;
                       case "Modifier": include("'.$dossier1.'/edit.php"); break;
                       case "delete": include("'.$dossier1.'/delete.php"); break;
                       case "view": include("'.$dossier1.'/view.php"); break;
                   }
                   ?>
                 ';
     $file=fopen($dossier1.'/index.php',"w+");
      fwrite($file,$texte);
      fclose($file);

      $url="./?app=".$nom;
      $up="UPDATE module SET nom_module='".$nom."',diminutif='".$captions."',detail='".$details."',url='".$url."',nom_dossier='".$dossier1."' where id='".$ids."'";
      $maj10=$bdd->query($up);

    
      $success="Mise a jour reussi";
}
  }
}
}

elseif($row==0){
  echo"
      <script type='text/javascript'>
      alert('Mise a jour reussi');
      window.location.href='../../?app=Modules&c=Lister';
      </script>

      "; die();

}

}



?>