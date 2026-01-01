<?php 


session_start();
try{
    $bdd=new PDO('mysql:host=localhost:3306;dbname=education','root','');
    $bdd->SetAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}

catch(Exception $e){
        die('Error:'.$e->getMessage());
}
?>