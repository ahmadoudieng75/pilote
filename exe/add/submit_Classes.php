<?php

if(isset($_POST['valider3'])){



$classe=$_POST['classe'];
$nbr=$_POST['nbr'];
$annne=$_POST['annee'];
if(empty($_POST['classe'])  || empty($_POST['nbr'])){
    echo "<script type=text/javascript>
      alert ('une champ est vide') 
      window.location.href='../../?app=Classes';
    </script>"; exit(1);
}
else{

$sql="SELECT classe FROM classe where classe='".$classe."' ";
$exe=$bdd->query($sql);
$nbre=$exe->rowcount();

if($nbre!=0){
    echo "<script type=text/javascript>
    alert ('annér existe deja') 
    window.location.href='../../?app=scolaires';
  </script>"; exit(1);
}
else if($nbre==0){
  $deletable=0;
    $ouv='null';
    $etat=0;
            

                 $requet=$bdd->prepare("Insert INTO classe(id_classe,classe,etat,deletable,annee)
                 
                 VALUES(:id_classe,:classe,:etat,:deletable,:annee)");

                 $requet->bindValue('id_classe','',PDO::PARAM_INT);
                 $requet->bindValue('classe',$classe,PDO::PARAM_STR);
                 $requet->bindValue('etat',$etat,PDO::PARAM_INT);  
                 $requet->bindValue('deletable',$deletable,PDO::PARAM_INT);
                 $requet->bindValue('annee',$annne,PDO::PARAM_STR);
         

                 $requet->execute() or die(print_r($requet->errorInfo()));
                 echo "
                 <script type='text/javascript'>
                 alert('Enregistrement reussi');
                 window.location.href='../../?app=Classes';
                 </script>
                "; die();
}

}

}
?>