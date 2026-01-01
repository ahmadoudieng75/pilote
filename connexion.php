

<?php

if(isset($_POST['valider_login'])){


$login=trim($_POST['login']);
$pass=trim(md5($_POST['pass']));
$error=[];
$succes_conect='';

$sql="SELECT nom,prenom,email,password FROM user where email='".$login."' and etat=1";
$exe=$bdd->query($sql);
$row=$exe->rowcount();

if($row!=0){
  $line=$exe->fetch(PDO::FETCH_ASSOC);
  extract($line);
  $nom=$line['nom'];
  $prenom=$line['prenom'];
  $login1=$line['email'];
  $mpass=$line['password'];

  if(strcmp($mpass,$pass)==0){
    
   $_SESSION['educ3']=$login;
 
 

  
   echo"
   <script src='./js/sweetalert.min.js'></script>
   <script type='text/javascript'>
 
   swal({
     title: 'Bienvenue sur Espace de travaille !',
     text: 'enregistrement reussi',
     icon: 'success',
     button: 'Ok',
    
    });
  

    

     

    location=' ./';  
    
   </script>
   "; die();


  


   


   
  

  }else if(strcmp($mpass,$pass)!=0){
    echo "
    <script type='text/javascript'>
    alert('Veuillez verfier votre mot de passe');
    window.location.href='login.php';
    </script>
   "; die();
  }
  
}else if($row==0){
    echo "
    <script type='text/javascript'>
    alert('Connexion Impossible');
    window.location.href='login.php';
    </script>
   "; die();
}
}
?>
<?php  
   if(isset($_SESSION['educ3']) && $_SESSION['educ3']){

   
?>
  <script>
      let i=0;

setInterval(()=>{
   document.write(i++);
}, 1)

let i=0;

setInterval(()=>{
   window.Loaction.href;
},1)
  </script>

  <?php } ?>

 