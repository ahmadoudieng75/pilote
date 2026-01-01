<?php
include('../../config/config.php');




$ids=$_POST['id_up'];
$noms=$_POST['nom_module'];
$caption=$_POST['diminutif'];
$details=trim(htmlentities($_POST['detail']));
$date= date('y/m/d h:i:s');

$req1="SELECT * FROM module where id='".$ids."'";
$s1=$bdd->query($req1);
$row=$s1->rowCount();
if($row!=0){

    $line=$s1->fetch(PDO::FETCH_ASSOC);
    extract($line);
    $nom_module1=$line['nom_module'];
    $captions1=$line['diminutif'];
  if($noms==$nom_module1){
          if($caption==$captions1){
              $maj1="UPDATE module SET detail='".$details."' where id='".$ids."' ";
              $exe3=$bdd->query($maj1);

              echo"
              <script type='text/javascript'>
              alert('Modification Reussie 1');
              window.location.href='../../?app=Modules&c=Lister';
              </script>

              "; die();
          }
          else if($caption!=$captions1){
              $vr="SELECT * FROM module where diminutif='".$caption."'";
              $exe=$bdd->query($vr);
              $row2=$exe->rowCount();
              if($row2==0){
                $maj2="UPDATE module SET detail='".$details."',diminutif='".$caption."' where id='".$ids."' ";
                $exe4=$bdd->query($maj2);
                echo"
                <script type='text/javascript'>
                alert('Modification Reussie 2');
                window.location.href='../../?app=Modules&c=Lister';
                </script>
  
                "; die();
              }
              else if($row2!=0){
                echo"
                <script type='text/javascript'>
                alert('le caption deja existant');
                window.location.href='../../?app=Modules&c=Lister';
                </script>
  
                "; die();
              }

          }
  }

  elseif($noms!=$nom_module1){
   if($caption==$captions1){
    $ver1="SELECT * FROM module where nom_module='".$noms."' and id<>'".$ids."' ";
    $exe5=$bdd->query($ver1);
    $row3=$exe5->rowCount();
    if($row3!=0){
      echo"
      <script type='text/javascript'>
      alert('le nom deja existant');
      window.location.href='../../?app=Modules&c=Lister';
      </script>

      "; die();
    }
    else if($row3==0){
      
      $dossier='../../fonctionnalites/'.$nom_module1;
      $dossier1='../../fonctionnalites/'.$noms;
      if(is_dir($dossier)){
       
        rename($dossier,$dossier1);
      }
     $fichier='../../exe/add/submit_'.$nom_module1.'.php';
     $fichier1='../../exe/add/submit_'.$noms.'.php';
      if(file_exists($fichier)){
        rename($fichier,$fichier1);
      }
     
    $fichier_edit='../../exe/edit/edit_'.$nom_module1.'.php';
    $fichier1_edit='../../exe/edit/edit_'.$noms.'.php';
    if(file_exists($fichier_edit)){
      rename($fichier_edit,$fichier1_edit);
    }

    $fichier_delete='../../exe/delete/delete_'.$nom_module1.'.php';
    $fichier1_delete='../../exe/delete/delete_'.$noms.'.php';
    if(file_exists($fichier_delete)){
      rename($fichier_delete,$fichier1_delete);
    }

    $fichier_state='../../exe/state/state_'.$nom_module1.'.php';
    $fichier1_state='../../exe/state/state_'.$noms.'.php';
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

      $url="./?app=".$noms;
      $up="UPDATE module SET nom_module='".$noms."',diminutif='".$caption."',detail='".$details."',url='".$url."',nom_dossier='".$dossier1."' where id='".$ids."'";
      $maj10=$bdd->query($up);
      echo"
      <script type='text/javascript'>
      alert('Enregistre reussi 8');
      window.location.href='../../?app=Modules&c=Lister';
      </script>

      "; die();


    }
  }
  elseif($caption!=$captions1){
    $vr4="SELECT * FROM module where diminutif='".$caption."'and id<>'".$ids."'";
$exe8=$bdd->query($vr4);
$row20=$exe8->rowCount();
if($row20!=0){
  echo"
  <script type='text/javascript'>
  alert('Mise a jour reussi 3');
  window.location.href='../../?app=Modules&c=Lister';
  </script>

  "; die();
}
else if($row20==0){
  $dossier='../../fonctionnalites/'.$nom_module1;
      $dossier1='../../fonctionnalites/'.$noms;
      if(is_dir($dossier)){
       
        rename($dossier,$dossier1);
      }
     $fichier='../../exe/add/add_'.$nom_module1.'.php';
     $fichier1='../../exe/add/submit_'.$noms.'.php';
      if(file_exists($fichier)){
        rename($fichier,$fichier1);
      }
     
    $fichier_edit='../../exe/edit/update_'.$nom_module1.'.php';
    $fichier1_edit='../../exe/edit/update_'.$noms.'.php';
    if(file_exists($fichier_edit)){
      rename($fichier_edit,$fichier1_edit);
    }

    $fichier_delete='../../exe/delete/delete_'.$nom_module1.'.php';
    $fichier1_delete='../../exe/delete/delete_'.$noms.'.php';
    if(file_exists($fichier_delete)){
      rename($fichier_delete,$fichier1_delete);
    }

    $fichier_state='../../exe/state/state_'.$nom_module1.'.php';
    $fichier1_state='../../exe/state/state_'.$noms.'.php';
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

      $url="./?app=".$noms;
      $up="UPDATE module SET nom_module='".$noms."',diminutif='".$caption."',detail='".$details."',url='".$url."',nom_dossier='".$dossier1."' where id='".$ids."'";
      $maj10=$bdd->query($up);
      echo"
      <script type='text/javascript'>
      alert('Mise a jour reussi 4');
      window.location.href='../../?app=Modules&c=Lister';
      </script>

      "; die();
}
  }
}
}

elseif($row==0){
  echo"
      <script type='text/javascript'>
      alert('Mise a jour reussi 5');
      window.location.href='../../?app=Modules&c=Lister';
      </script>

      "; die();

}





?>