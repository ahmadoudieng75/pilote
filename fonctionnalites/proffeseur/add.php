



   <?php include('./exe/add/submit_Classes.php'); ?>
<div id="content-header">
				<div id="breadcrumb">
				<a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
				<a href="#">Form elements</a>
				<a href="#" class="current">Validation</a>
				</div>
                <h1>GESTION DES PROFFESEUR</h1>
			</div>

            <div class="container-fluid">
				<div class="row-fluid">
					<div class="span12">

                    <div class="widget-title">
								<span class="icon">
									<i class="icon-info-sign"></i>									
								</span>
								<button class="btn btn-success"><a href="./?app=Classes&c=Lister"  style="color: white;"> lister les proffesuer</a></button>
                                <button class="btn btn-warning">ajouter proffesuer</button>
                                <button class="btn btn-danger"><a href="./?app=Modules&c=Lister"  style="color: white;">supprimer proffeseur</a></button>
                             
                              
                             
							</div>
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
								<form class="form-horizontal" method="post">
                                <div class="control-group">
                                        <label class="control-label">Nom proffeurs</label>
                                        <div class="controls">
                                            <input type="text" name="classe" id="required">
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Prenom</label>
                                        <div class="controls">
                                            <input type="number" name="nbr" id="required">
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Téléphone</label>
                                        <div class="controls">
                                            <input type="number" name="nbr" id="required">
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Matières</label>
                                        <div class="controls">
                                            <input type="number" name="nbr" id="required">
                                        </div>
                                    </div>
 
                                   
                                   
                                   
                                    <div class="form-actions">
                                        <input type="submit" name="valider3" value="Validate" class="btn btn-success">
                                        <input type="reset"  class="btn btn-danger">
                                    </div>
                                </form>
							</div>
						</div>			
					</div>
				</div>
            </div>



































































































































