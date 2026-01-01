<?php
  if(isset($_GET['id_del'])){

    $id=$_GET['id_del'];
    $requet="SELECT * FROM module where id='".$id."' ";
    $exe=$bdd->query($requet);
    $nbre=$exe->rowCount();
    if($nbre!=0){

        $req="DELETE FROM module where id='".$id."'" ;
        $sup=$bdd->query($req);
        echo "<script type='text/javascript'>
        alert('Suppression reussi');
        window.location.href='../../?app=Modules&c=Lister';
        </script>
        "; die();
    }
    else if($nbre==0){
        echo "<script type='text/javascript'>
        alert('Echec de la suppression');
        window.location.href='../../?app=Modules&c=Lister';
        </script>
        "; die();
    }
}
  

?>