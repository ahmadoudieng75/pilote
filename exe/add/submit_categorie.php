<?php
include('../../../config/config.php');

$nom_cat=$_POST['nom_cat'];
$caption=$_POST['diminutif_cat'];
$detail=trim(htmlentities($_POST['detail']));
$date= date('y/m/d h:i:s');

if(empty($_POST['nom_cat']) || empty($_POST['diminutif_cat'])){
    echo "<script type=text/javascript>
      alert ('une champ est vide') 
      window.location.href='../../?app=categorie';
    </script>"; exit(1);
}
else if(!empty($_POST['nom_cat']) || !empty($_POST['diminutif_cat'])){

    $req="SELECT nom_cat,captions FROM categorie where nom_cat='".$nom_cat."' or captions='".$caption."'";
    $exe=$bdd->query($req);
    $nbre=$exe->rowCount();

if($nbre!=0){
    echo "<script type=text/javascript>
    alert ('categorie existe deja') 
    window.location.href='../../?app=categorie';
  </script>"; exit(1);
}
else if($nbre==0){
 
    
    $etat=0;
               $delettable=0;

                 $requet=$bdd->prepare("Insert INTO categorie(id,nom_cat,captions,detail,etat,deletable)
                 
                 VALUES(:id,:nom_cat,:captions,:detail,:etat,:deletable)");

                 $requet->bindValue('id','',PDO::PARAM_INT);
                 $requet->bindValue('nom_cat',$nom_cat,PDO::PARAM_STR);
                 $requet->bindValue('captions',$caption,PDO::PARAM_STR);
                 $requet->bindValue('detail',$detail,PDO::PARAM_STR);
                 $requet->bindValue('etat',$etat,PDO::PARAM_INT);
                 $requet->bindValue('deletable',$delettable,PDO::PARAM_INT);

                 $requet->execute() or die(print_r($requet->errorInfo()));
                 echo "
                 <script type='text/javascript'>
                 alert('Enregistrement reussi');
                 window.location.href='../../?app=categorie';
                 </script>
                "; die();
}

}


?>