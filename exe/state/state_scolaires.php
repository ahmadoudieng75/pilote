<?php
include('../../config/config.php');

    $ids=$_POST['id_up'];
    $etats=" ";
    $message=" ";
    $sql="SELECT etat FROM configuration where annee='".$ids."' ";
    $exe=$bdd->query($sql);
    $row=$exe->rowcount();
    if($row!=0){
        $line=$exe->FETCH(PDO::FETCH_ASSOC);
        extract($line);
        $etat=$line['etat'];
        if($etat==1){
            echo "
            <script type='text/javascript'>
            alert('aucun année en activ');
            window.location.href='../../?app=scolaires&c=Lister';
            </script>
           "; die();
         
      
        }
        elseif($etat==0){
          $etats=1;
          $message="module activer";
          $up="UPDATE configuration set etat='0' where annee!='".$ids."' ";
        $ex=$bdd->query($up);

          $req_up="UPDATE configuration set etat='1' where annee='".$ids."'";
          $exe_up=$bdd->query($req_up);


           
        echo "
        <script type='text/javascript'>
        alert('reussi');
        window.location.href='../../';
        </script>
       "; die();
        }
      
      
    }
    elseif($row==0){
        echo"
        <script type='text/javascript'>
        alert('Pas d'enregistrement sur ce numero');
        window.location.href=../../?app=Modules&c=Lister;
        </script>
        "; die();
    }





?>