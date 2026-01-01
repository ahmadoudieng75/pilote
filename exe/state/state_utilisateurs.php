<?php
include('../../config/config.php');
if(isset($_GET['id'])){
    $ids=$_GET['id'];
    $etats=" ";
    $message=" ";
    $sql="SELECT etat FROM user where id_user='".$ids."' and delettable='0'";
    $exe=$bdd->query($sql);
    $row=$exe->rowcount();
    if($row!=0){
        $line=$exe->FETCH(PDO::FETCH_ASSOC);
        extract($line);
        $etat=$line['etat'];
        if($etat==1){
          $etats=0;
          $message="utilisateurs desactiver";
        }
        elseif($etat==0){
          $etats=1;
          $message="utilisateurs activer";
        
        }
        $up="UPDATE user set etat='".$etats."' where id_user='".$ids."'";
        $ex=$bdd->query($up);
        echo "
                  <script type='text/javascript'>
                  alert('".$message."');
                  window.location.href='../../?app=utilisateurs&c=Lister';
                  </script>
                 "; die();
    }
    elseif($row==0){
        echo"
        <script type='text/javascript'>
        alert('Pas d'enregistrement sur ce numero');
        window.location.href=../../?app=utilisateurs&c=Lister;
        </script>
        "; die();
    }

}
elseif(!isset($_GET['id'])){
    echo"
    <script type='text/javascript'>
    alert('Pas d'enregistrement sur ce numero');
    window.location.href=../../?app=utilisateurs&c=Lister;
    </script>
    "; die();
}



?>