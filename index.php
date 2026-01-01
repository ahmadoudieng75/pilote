<!DOCTYPE html>

<?php include('config/config.php'); 

$ver="SELECT * FROM user";
$reqs=$bdd->query($ver);
$vor=$reqs->rowcount();

if($vor==0){
  include('register.php');
}elseif($vor!=0){


if(!isset($_SESSION['educ3'])){
  include('login.php');
}else if(isset($_SESSION['educ3'])){
  

  $log=$_SESSION['educ3'];
  $succes_conect="Reussi";
  $sql="SELECT * FROM user where email='".$log."'";
    
  $exe=$bdd->query($sql);
  $row=$exe->rowcount();
  if($row!=0){
    
    $line=$exe->fetch(PDO::FETCH_ASSOC);
    extract($line);
    $nom=$line['nom'];
    $prenom=$line['prenom'];
    $groupe=$line['groupe'];
    $img=$line['image'];
 
  
    
  }


?>

<html lang="fr">
<head>






 <?php include('./partials/head.php'); 
 
 ?>

</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="dashboard.html">Pilote</a></h1>
</div>
<!--close-Header-part--> 

<!--top-Header-messaages-->
<div class="btn-group rightzero"> <a class="top_message tip-left" title="Manage Files"><i class="icon-file"></i></a> <a class="top_message tip-bottom" title="Manage Users"><i class="icon-user"></i></a> <a class="top_message tip-bottom" title="Manage Comments"><i class="icon-comment"></i><span class="label label-important">5</span></a> <a class="top_message tip-bottom" title="Manage Orders"><i class="icon-shopping-cart"></i></a> </div>
<!--close-top-Header-messaages--> 

<?php include('./partials/header.php'); ?>

<?php include('./partials/sidebar.php'); ?>
<div id="content">
  <?php include('content.php'); ?>
</div>
</div>
</div>

  <?php include('./partials/js.php'); ?>
</body>

</html>


<?php


}} ?>
