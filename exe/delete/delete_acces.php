<?php
include('../../config/config.php');

    $id=$_POST['id_delete'];
    $requet="SELECT * FROM acces where id_ac='".$id."' ";
    $exe=$bdd->query($requet);
    $nbre=$exe->rowCount();
    if($nbre!=0){

        $req="DELETE FROM acces where id_ac='".$id."'" ;
        $sup=$bdd->query($req);
        echo "<script type='text/javascript'>
        alert('Suppression reussi');
        window.location.href='../../?app=acces';
        </script>
        "; die();
    }
    else if($nbre==0){
        echo "<script type='text/javascript'>
        alert('".$id."');
        window.location.href='../../?app=groupe';
        </script>
        "; die();
    }


?>