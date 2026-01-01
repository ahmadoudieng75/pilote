<?php  

if(isset($_GET['id'])){
    $id=$_GET['id'];
    
    $res_d="SELECT * FROM eleve where id='".$id."'";
    $exe_d=$bdd->query($res_d);
    $row_d=$exe_d->rowCount();

    if($row_d!=0){
     $line_d=$exe_d->fetch(PDO::FETCH_ASSOC);
     extract($line_d);
    }
   ?>

<div id="content-header">
  
				<div id="breadcrumb">
				<a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
				<a href="#">Form elements</a>
				<a href="#" class="current">Validation</a>
        
				</div>
   
			</div>
<div class="container-fluid">
<div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title"><span class="icon"><i class="icon-tasks"></i></span>
          <h5>Site Analytics</h5>
          
                            
          <button type="button" class="btn btn-warning profil"><icon class="icon-random" style="color:white;"></icon> Ajouter profil</button>
                               
                                <button class="btn btn-success"><a href="./?app=Modules&c=Lister"  style="color: white;"><icon class="icon-random" style="color:white;"></icon> Payer Scolarites</a></button>
                                <button class="btn btn-warning"><icon class="icon-random" style="color:white;"></icon> Ajouter profil</button>
                                <button class="btn btn-danger"><a href="./?app=Modules&c=Lister"  style="color: white;"><icon class="icon-random" style="color:white;"></icon> Notifier une Absences</a></button>
                                <button class="btn btn-warning"><icon class="icon-random" style="color:white;"></icon> Notes</button>
                                <button class="btn btn-danger"><a href="./?app=Modules&c=Lister"  style="color: white;"><icon class="icon-random" style="color:white;"></icon> Bulltins</a></button>
                                <button class="btn btn-danger">  <a href="./?app=eleves&c=Modifier&id=<?php echo $id ?>"  style="color: white; cursor: pointer;"> Modifier des infos</a></button>
        </div>
        <div class="widget-content">
          <div class="row-fluid">
            <div class="span4">
            <h3 class="mb-2">Information de l'élèves</h3>
                        <p class="mb-1" style="font-size: 15px;"><strong >Nom :</strong> <?php echo $line_d['nom'] ?></p>
                        <p class="mb-1"  style="font-size: 15px;"><strong>Prénom :</strong> <?php echo $line_d['prenom'] ?></p>
                        <p class="mb-1"  style="font-size: 15px;"><strong>Sexe :</strong> <?php echo $line_d['sexe'] ?></p>
                        <p class="mb-1"  style="font-size: 15px;"><strong>Date de Naissance :</strong> <?php echo $line_d['date_naiss'] ?></p>
                        <p class="mb-1"  style="font-size: 15px;"><strong>Lieu de Naissance :</strong> <?php echo $line_d['lieu_naiss'] ?></p>
                        <p class="mb-1"  style="font-size: 15px;"><strong>N° Matricule  :</strong>
                        <?php 
                           switch($line_d['classe']){
                            case 'collèges_1': echo 'EDUCC1N'.$line_d['matricule']; break;
                            case 'collèges_2': echo 'EDUCC2N'.$line_d['matricule']; break;
                           }
                           
                        ?>
                    </p>
                        <p class="mb-1" style="font-size: 15px;" ><strong>Classe :</strong> <?php echo $line_d['classe'] ?></p>
                        <p class="mb-1"  style="font-size: 15px;"><strong>Nationnalites  :</strong> <?php echo $line_d['nationnalite'] ?></p>

                        <br>
                        <br>
                        <p class="mb-1"  style="font-size: 15px;"><strong>Nom du pére :</strong> <?php echo $line_d['nom_corres'] ?></p>
                        <p class="mb-1"  style="font-size: 15px;"><strong>N° Téléphone du correspondant :</strong> <?php echo $line_d['numero_corres'] ?></p>
                
            </div>
            <div class="span4">
            <div class="" style="justify-content:center;align-items:center;text-align:center;">
            <div class="profile-cover bg-dark position-relative mb-4">
                    <div class="user-profile-avatar shadow position-absolute top-50 start-0 translate-middle-x">
                    <?php if($line_d['photo']!=""){ ?>
                            <img src="./profile/eleve/<?php echo $line_d['photo']; ?>" alt="..." width="200px" height="100px">
                            <?php }else if($line_d['photo']==""){ ?>
                              <img src="https://via.placeholder.com/110X110/212529/fff" alt="...">
                              <?php } ?>
                
                    </div>
                  </div>
                         <a href="javascript:;" class="btn btn-dark"><ion-icon name="send-sharp"></ion-icon>Paiement de scolarites</a>   <br>
                      
                         <p style="text-align: center;"><strong>Année Scolaires: 2020-2021</strong></p>
                     
                      </div>
            </div>
 
          </div>
        </div>
      </div>
    </div>
</div>

<?php } ?>

















<!-- ajouter une photo eleve -->
<?php  


if(isset($line_d['id'])){
$id_ph=$line_d['id'];

?>

      <div class="card-body">
        <div id="exampleModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalPopoversLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
           
              <p>
              <?php
                          if(isset($error) && count($error)!=0){
                            
                            echo"<div class='alert alert-danger' style='background:red;color:white;' >
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>&times;</button>
                            ";
                            foreach($error as $errors){
                                echo '   '.$errors .'</br>';
                              
                            }
                            
                            echo"</div>";
                           

                          }else if(isset($succes) && $succes!=""){
                              echo "<div class='alert alert-success'>
                              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>&times;</button>
                              $succes</div>";
                          }
                    ?>
              </p>
              <div class="modal-body">
              <form method="POST" enctype="multipart/form-data">
           
         
          
                          <div class="c2" style="align-items: center;justify-content:center;display:flex;">
                          <input type="file" id="image-input" name="photo" accept="image/png, image/jpg">
                          <label for="image-input" style="background: red;">
                            <i class="fa fa-picture-o" aria-hidden="true" style="color: red;"></i>
                            image principale
                             </i>&nbsp;
                          </label>
                          <div id="display-image" style="align-items: center;justify-content:center;text-align:center;border:solid 1px black;">
                            <img src="./images/add_im.jpg" width="80%">
                          </div>
                          </div>
          
                            
          
              
              </div>
              <div class="modal-footer">
                <button type="reset" class="btn  btn-secondary" data-dismiss="modal">Annuler</button>
                <button name="valider" class="btn  btn-primary">Enregistrer</button>
              </div>
              </form>

            </div>
          </div>
        </div>
      </div>

      <?php 
         if(isset($_POST['valider'])){
          $error=[];
          $succes="";


          $cible='./profile/eleve/';
          $extensions=array('.jpg','.gif','.jpeg','.png','.JPG','.GIF','.JPEG','.PNG');
  
  
  
          $extension_1=strrchr($_FILES['photo']['name'],'.');
          $nom_file_1=$_FILES['photo']['name'];
          $taille_1=$_FILES['photo']['size'];
          $tmp_1=$_FILES['photo']['tmp_name'];



          if((strstr($nom_file_1,"."))!=""){
            if(!in_array($extension_1,$extensions)){
  
         
               $error[]="Extensions Non autorises";
               
            }
         
            }

            if(count($error)==0){

              if(move_uploaded_file($_FILES['photo']['tmp_name'],$cible.$nom_file_1)){

              $req_up="UPDATE eleve SET photo='".$nom_file_1."' where id='".$id_ph."'";
              $exe_up=$bdd->query($req_up);
              $succes="Photo Enregistrer";
            }
          }
         }
      ?>
      <?php } ?>
  
      <style>
         
              

         #display-image .fa{
         font-size:90px;
         background: red;
         
         }
         .rek{
         display: inline-block;
         }
         #display-image{
         width:95px;
         justify-content: center;
         margin-left: 50px;
         margin-top: 10px;
         height:100px;
         
         background-position: center;
         background-size: cover;
         }
         
         
         .fs{
         display: flex;
         width:auto;
         }
         
         input[type="file"]{
         display: none;
         }
         
         .c2 label{
         color:white;
         height:40px;
         width:200px;
         background-color: #f5af09;
         
         font-family:"Montserrat",sans-serif;
         font-size: 15px;
         display: flex;
         justify-content: center;
         align-items: center;
         }
         
         .dd{
         display: flex;
         }
         
         
         
                    </style>
<!-- end ajouter photo eleves -->















<!-- yyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyy -->
<link rel="stylesheet" href="assets/css/plugins/jquery.lineProgressbar.css">
                                <script>
                                  const image_input = document.querySelector("#image-input");

image_input.addEventListener("change", function() {
  const reader = new FileReader();
  reader.addEventListener("load", () => {
    const uploaded_image = reader.result;
    document.querySelector("#display-image").style.backgroundImage = `url(${uploaded_image})`;
    document.querySelector("#display-image img").style.display = `none`;

  });
  reader.readAsDataURL(this.files[0]);
});
















                                </script>

            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
          



<script>
              $(document).ready(function(){
	$(document).on('click', '.info', function(){
		var id=$(this).val();

 
		$('#exampleModalup').modal('show');
         

    $tr= $(this).closest('tr');

    var data= $tr.children("td").map(function() {
       return $(this).text();
    }).get();

    console.log(data);

    $('#id_up').val(data[0]);
 

	});
});
            </script>











<script>
              $(document).ready(function(){
	$(document).on('click', '.profil', function(){
		var id=$(this).val();

 
		$('#exampleModal').modal('show');
         

    $tr= $(this).closest('tr');

    var data= $tr.children("td").map(function() {
       return $(this).text();
    }).get();

    console.log(data);

    $('#id_up').val(data[0]);


	});
});
            </script>


<!-- yyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyy -->







































          <script>
              $(document).ready(function(){
	$(document).on('click', '.prime', function(){
		var id=$(this).val();

 
		$('#example').modal('show');
         

    $tr= $(this).closest('tr');

    var data= $tr.children("td").map(function() {
       return $(this).text();
    }).get();

    console.log(data);

    $('#id_up').val(data[0]);


	});
});
            </script>

           <!-- end detail de l'eleves format pdf -->
       