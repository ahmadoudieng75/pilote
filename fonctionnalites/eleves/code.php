<?php 
 if(isset($_POST['checking_viewbtn'])){
    $s_id= $_POST['student_id'];
    echo $return = $s_id;
    
    
    $req_d="SELECT * FROM eleve where id='".$s_id."'";
    $exe_d=$bdd->query($req_d);
    $row_d=$exe_d->rowCount();

    if($row_d!=0){
        $line_d=$exe_d->FETCH(PDO::FETCH_ASSOC);
        extract($line_d);
        $classes=$line_d['classe'];

    }
 }














?>