 
 <?php

if(isset($_GET['id'])){
    $ids=$_GET['id'];
    
    $nom="";
    $prenom="";
    $date_naiss="";
    $lieu_naiss="";
    $sexe="";
    $tel="";
    $nom_corres="";
    $classe="";
    $mail="";
    $adresee="";
    $sql="SELECT * FROM eleve where id='".$ids."' and deletable=0 ";
    $exe=$bdd->query($sql);
    $row=$exe->rowCount();

    if($row!=0){
        $line=$exe->fetch(PDO::FETCH_ASSOC);
        extract($line);

        $annn=$line['annee'];
        $nom=$line['nom'];
        $prenom=$line['prenom'];
        $date_naiss=$line['date_naiss'];
        $lieu_naiss=$line['lieu_naiss'];
        $sexe=$line['sexe'];
        $tel=$line['numero_corres'];
        $nom_corres=$line['nom_corres'];
        $classe=$line['classe'];
        $mail=$line['email'];
        $adresee=$line['adresse'];
        $nation=$line['nationnalite'];
    

    }

    include('./exe/edit/edit_eleves.php');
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
                <div class="span10">
                    
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
            <h5>Personal-info</h5>
            <div class="widget-title">
								
							  <button type="button" class="btn btn-warning profil"><icon class="icon-random" style="color:white;"></icon> Ajouter profil</button>
                               
                                <button class="btn btn-success"><a href="./?app=Modules&c=Lister"  style="color: white;"><icon class="icon-random" style="color:white;"></icon> Payer Scolarites</a></button>
                                <button class="btn btn-warning"><icon class="icon-random" style="color:white;"></icon> Ajouter profil</button>
                                <button class="btn btn-danger"><a href="./?app=Modules&c=Lister"  style="color: white;"><icon class="icon-random" style="color:white;"></icon> Notifier une Absences</a></button>
                                <button class="btn btn-warning"><icon class="icon-random" style="color:white;"></icon> Notes</button>
                                <button class="btn btn-danger"><a href="./?app=Modules&c=Lister"  style="color: white;"><icon class="icon-random" style="color:white;"></icon> Bulltins</a></button>
                                <button class="btn btn-danger">  <a href="./?app=eleves&c=Modifier&id=<?php echo $id ?>"  style="color: white; cursor: pointer;"> Modifier des infos</a></button>
                             
                              
                             
							</div>
                            
          </div>
          <p style="color:red;"><strong> les champs avec asterique sont obligatoires </strong></p>
          <div class="widget-content nopadding">
          <p>
                                <?php
                              if(isset($error) && count($error)!=0){
                                
                                echo" <div class='alert alert-error alert-block'> <a class='close' data-dismiss='alert' href='#'>×</a>
                              
                                ";
                                foreach($error as $errors){
                                    echo ' <p>'.$errors.'</p><br>  ';
                                  
                                }
                                
                                echo"</div>";
                               

                              }else if(isset($succes) && $succes!=""){
                                  echo "<div class='alert alert-success'> <a class='close' data-dismiss='alert' href='#'>×</a>
                        
                                  $succes</div>";
                              }
                        ?>
                                </p>
            <form  method="POST" class="form-horizontal" enctype="multipart/form-data">
            <input name="annee" type="hidden" value="<?php echo $ann ?>">
              <div class="control-group">
                <label class="control-label">Nom <strong style="color: red;">*</strong>: </label>
                <div class="controls">
                  <input type="text" class="span11" value="<?php echo $nom ?>" name="nom" placeholder="Nom de l'eleve" />
                </div>
                
              </div>
              <div class="control-group">
                <label class="control-label">Prènom <strong style="color: red;">*</strong>:</label>
                <div class="controls">
                  <input type="text" class="span11" name="prenom"  value="<?php echo $prenom ?>"placeholder="Prénom de l'éléve" />
                </div>
              </div>
              <div class="control-group" >
                <label class="control-label">Sexe <strong style="color: red;">*</strong>:</label>
                <div class="controls" >
                  <select name="sexe" class="span11">
                    <option  value="feminin">Feminin</option>
                    <option value="masculin">Masculin</option>
                  </select>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Date Naissance <strong style="color: red;">*</strong>:</label>
                <div class="controls">
                  <input type="date" value="<?php echo $date_naiss ?>"  name="date_naiss" class="span11" placeholder="Date de Naissance"  />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Lieu de Naissance <strong style="color: red;">*</strong>:</label>
                <div class="controls">
                  <input type="text" value="<?php echo $lieu_naiss ?>" name="lieu_naiss" class="span11" placeholder="Lieu de Naissance" />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Téléphone Correspondant :</label>
                <div class="controls">
                  <input type="number" name="tel" value="<?php echo $tel ?>" class="span11" placeholder="Numero téléphone" />
             </div>
              </div>
              <div class="control-group">
                <label class="control-label">Nom et Prènom  Correspondant :</label>
                <div class="controls">
                  <input type="text" name="nom_corres" value="<?php echo $nom_corres ?>" class="span11" placeholder="Nom et prenom" />
             </div>
              </div>
              <div class="control-group">
                <label class="control-label">Classes</label>
                <div class="controls">
                  <select name="classe" class="span11">
                  <option>selectionnez la classe</option>
                                        <?php
                  $req="SELECT * FROM classe where etat=1 order by classe asc";
                  $exe=$bdd->query($req);
                  $row=$exe->rowcount();
                   if($row!=0){
                     while($line=$exe->fetch(PDO::FETCH_ASSOC)){
                       extract($line);
                       $ids=$line['id_classe'];
                       $nom=$line['classe'];
                       echo"
                    
                         <option value='$nom'>
                         $nom
                         </option>
                         
                       ";
                     }
                   }
                  ?>
                  </select>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Email :</label>
                <div class="controls">
                  <input type="email" name="mail" class="span11" value="<?php echo $mail ?>" placeholder="Adresse Email" required="required"/>
             </div>
              </div>
              <div class="control-group">
                <label class="control-label">Adresse :</label>
                <div class="controls">
                  <input type="text"  name="adresse" value="<?php echo $adresee ?>" class="span11"  />
             </div>
              </div>
              <div class="control-group">
                <label class="control-label">Nationnalites :</label>
                <div class="controls">
                  <input type="text" name="nation" value="<?php echo $nation ?>" class="span11" />
             </div>
              </div>
              <div class="form-actions">
                                        <input type="submit" name="valider" value="Validate" class="btn btn-success">
                                        <input type="reset"  class="btn btn-danger">
                                    </div>
            </form>
          </div>

          
        </div>
        
      </div>
						</div>			
					</div>
				</div>
            </div>
<?php } ?>

 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 