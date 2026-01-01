 
 
   <?php include('./exe/add/submit_inscription.php'); ?>
<div id="content-header">
				<div id="breadcrumb">
				<a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
				<a href="#">Form elements</a>
				<a href="#" class="current">Validation</a>
				</div>
        <h1>GESTION DES INSCRIPTIONS</h1>  
			</div>

            <div class="container-fluid">
				<div class="row-fluid">
                <div class="span10">
                    
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
            <h5>Personal-info</h5>
            <div class="widget-title">
								<span class="icon">
									<i class="icon-info-sign"></i>									
								</span>
								<button class="btn btn-success"><a href="./?app=utilisateurs&c=Lister"  style="color: white;"> lister élèves par classes</a></button>
                                <button class="btn btn-warning">ajouter une classes</button>
                                <button class="btn btn-danger"><a href="./?app=Modules&c=Lister"  style="color: white;">supprimer modules</a></button>
                             
                              
                             
							</div>
                            
          </div>
          <p style="color:red;"><strong> les champs avec asterique sont obligatoires </strong></p>
          <div class="widget-content nopadding">
          <p>
                                <?php
                              if(isset($error) && count($error)!=0){
                                
                               
                                foreach($error as $errors){
                                 
                                    echo"
                                    <script src='./js/sweetalert.min.js'></script>
                                    <script>
                                      swal({
                                      title: ' $errors ',
                                      text: 'Erreur',
                                      icon: 'error',
                                      button: 'Ok',
                                    });
                                    </script>
                                    ";
                                  
                                }
                                
                                echo"</div>";
                               

                              }else if(isset($succes) && $succes!=""){
                                echo"
                                <script src='./js/sweetalert.min.js'></script>
                                <script>
                                  swal({
                                  title: '$succes',
                                  text: 'Succes !',
                                  icon: 'success',
                                  button: 'Ok',
                                });
                                </script>
                                ";
                              }
                        ?>
                                </p>
            <form  method="POST" class="form-horizontal" enctype="multipart/form-data">
            <input name="annee" type="hidden" value="<?php echo $ann ?>">
              <div class="control-group">
                <label class="control-label">Nom <strong style="color: red;">*</strong>: </label>
                <div class="controls">
                  <input type="text" class="span11" name="nom" placeholder="Nom de l'eleve" />
                </div>
                
              </div>
              <div class="control-group">
                <label class="control-label">Prènom <strong style="color: red;">*</strong>:</label>
                <div class="controls">
                  <input type="text" class="span11" name="prenom" placeholder="Prénom de l'éléve" />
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
                  <input type="date"  name="date_naiss" class="span11" placeholder="Date de Naissance"  />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Lieu de Naissance <strong style="color: red;">*</strong>:</label>
                <div class="controls">
                  <input type="text" name="lieu_naiss" class="span11" placeholder="Lieu de Naissance" />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Téléphone Correspondant :</label>
                <div class="controls">
                  <input type="number" name="tel" class="span11" placeholder="Numero téléphone" />
             </div>
              </div>
              <div class="control-group">
                <label class="control-label">Nom et Prènom  Correspondant :</label>
                <div class="controls">
                  <input type="text" name="nom_corres" class="span11" placeholder="Nom et prenom" />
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
                  <input type="email" name="mail" class="span11" placeholder="Adresse Email" required="required"/>
             </div>
              </div>
              <div class="control-group">
                <label class="control-label">Adresse :</label>
                <div class="controls">
                  <input type="text"  name="adresse" class="span11"  />
             </div>
              </div>
              <div class="control-group">
                <label class="control-label">Nationnalites :</label>
                <div class="controls">
                  <input type="text" name="nation" class="span11" />
             </div>
              </div>
              <div class="form-actions">
                                        <input type="submit" name="valider_ins"  class="btn btn-success">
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


 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 