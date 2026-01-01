<?php
include('../../../config/config.php');

$nom_cat=$_POST['nom_cat'];
$sous_cat=$_POST['sous_cat'];

$date= date('y/m/d h:i:s');

if(empty($_POST['nom_cat']) || empty($_POST['sous_cat'])){
    echo "<script type=text/javascript>
      alert ('une champ est vide') 
      window.location.href='../../?app=sous_catégorie';
    </script>"; exit(1);
}
else if(!empty($_POST['nom_cat']) || !empty($_POST['diminutif_cat'])){

    $req="SELECT sous_cat FROM sous_categorie where sous_cat='".$sous_cat."' ";
    $exe=$bdd->query($req);
    $nbre=$exe->rowCount();

if($nbre!=0){
    echo "<script type=text/javascript>
    alert ('categorie existe deja') 
    window.location.href='../../?app=sous_catégorie';
  </script>"; exit(1);
}
else if($nbre==0){
 
    
    $etat=0;
               $delettable=0;

                 $requet=$bdd->prepare("Insert INTO sous_categorie(id,sous_cat,categorie,etat,deletable)
                 
                 VALUES(:id,:sous_cat,:categorie,:etat,:deletable)");

                 $requet->bindValue('id','',PDO::PARAM_INT);
                 $requet->bindValue('sous_cat',$sous_cat,PDO::PARAM_STR);
                 $requet->bindValue('categorie',$nom_cat,PDO::PARAM_INT);
         
                 $requet->bindValue('etat',$etat,PDO::PARAM_INT);
                 $requet->bindValue('deletable',$delettable,PDO::PARAM_INT);

                 $requet->execute() or die(print_r($requet->errorInfo()));
                 echo "
                 <script type='text/javascript'>
                 alert('Enregistrement reussi');
                 window.location.href='../../?app=sous_catégorie';
                 </script>
                "; die();
}

}


?>