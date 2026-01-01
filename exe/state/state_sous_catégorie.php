<?php
include('../../../config/config.php');
if(isset($_GET['id'])){
    $ids=$_GET['id'];
    $etats=" ";
    $message=" ";
    $sql="SELECT etat FROM sous_categorie where id='".$ids."' and deletable='0'";
    $exe=$bdd->query($sql);
    $row=$exe->rowcount();
    if($row!=0){
        $line=$exe->FETCH(PDO::FETCH_ASSOC);
        extract($line);
        $etat=$line['etat'];
        if($etat==1){
          $etats=0;
          $message="module desactiver";
        }
        elseif($etat==0){
          $etats=1;
          $message="module activer";
        
        }
        $up="UPDATE sous_categorie set etat='".$etats."' where id='".$ids."'";
        $ex=$bdd->query($up);
        echo "
                  <script type='text/javascript'>
                  alert('".$message."');
                  window.location.href='../../?app=sous_catégorie&c=Lister';
                  </script>
                 "; die();
    }
    elseif($row==0){
        echo"
        <script type='text/javascript'>
        alert('Pas d'enregistrement sur ce numero');
        window.location.href=../../?app=sous_catégorie&c=Lister;
        </script>
        "; die();
    }

}
elseif(!isset($_GET['id'])){
    echo"
    <script type='text/javascript'>
    alert('Pas d'enregistrement sur ce numero');
    window.location.href=../../?app=sous_catégorie&c=Lister;
    </script>
    "; die();
}



?>