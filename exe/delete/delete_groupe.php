<?php
include('../../config/config.php');

    $id=$_POST['id_delete'];
    $requet="SELECT * FROM groupe where id_group='".$id."' ";
    $exe=$bdd->query($requet);
    $nbre=$exe->rowCount();
    if($nbre!=0){

        $req="DELETE FROM groupe where id_group='".$id."'" ;
        $sup=$bdd->query($req);
        echo "<script type='text/javascript'>
        alert('Suppression reussi');
        window.location.href='../../?app=groupe&c=Lister';
        </script>
        "; die();
    }
    else if($nbre==0){
        echo "<script type='text/javascript'>
        alert('".$id."');
        window.location.href='../../?app=groupe&c=Lister';
        </script>
        "; die();
    }


?>