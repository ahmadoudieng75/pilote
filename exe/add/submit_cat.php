<?php
include('../../config/config.php');

$anne=$_POST['nom_cat'];

if(empty($_POST['nom_cat'])){
    echo "<script type=text/javascript>
      alert ('une champ est vide') 
      window.location.href='../../?app=cat';
    </script>"; exit(1);
}
else{

$sql="SELECT nom_cat FROM categorie where nom_cat='".$anne."' ";
$exe=$bdd->query($sql);
$nbre=$exe->rowcount();

if($nbre!=0){
    echo "<script type=text/javascript>
    alert ('annér existe deja') 
    window.location.href='../../?app=cat';
  </script>"; exit(1);
}
else if($nbre==0){
 
    $ouv='null';
    $etat=0;
            

                 $requet=$bdd->prepare("Insert INTO categorie(id,nom_cat,etat)
                 
                 VALUES(:id,:nom_cat,:etat)");

                 $requet->bindValue('id','',PDO::PARAM_INT);
                 $requet->bindValue('nom_cat',$anne,PDO::PARAM_STR);
  
                 $requet->bindValue('etat',$etat,PDO::PARAM_INT);
         

                 $requet->execute() or die(print_r($requet->errorInfo()));
                 echo "
                 <script type='text/javascript'>
                 alert('Enregistrement reussi');
                 window.location.href='../../?app=cat';
                 </script>
                "; die();
}

}


?>