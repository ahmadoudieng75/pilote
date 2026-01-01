




   <?php include('./exe/add/submit_groupe.php'); ?>
<div id="content-header">
				<div id="breadcrumb">
				<a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
				<a href="#">Form elements</a>
				<a href="#" class="current">Validation</a>
				</div>
                <h1>Ajouter Un Module</h1>
			</div>

            <div class="container-fluid">
				<div class="row-fluid">
					<div class="span12">

                    <div class="widget-title">
								<span class="icon">
									<i class="icon-info-sign"></i>									
								</span>
								<button class="btn btn-success"><a href="./?app=groupe&c=Lister"  style="color: white;"> lister tout les grouprs</a></button>
                                <button class="btn btn-warning">ajouter groupe</button>
                                <button class="btn btn-danger"><a href="./?app=groupe&c=Lister"  style="color: white;">supprimer groupe</a></button>
                             
                              
                             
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
                                        <label class="control-label">Groupe</label>
                                        <div class="controls">
                                            <input type="text" name="nom_groupe" id="required">
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label">Captions</label>
                                        <div class="controls">
                                            <input type="text" name="diminutif_group" id="required">
                                        </div>
                                    </div>
                                   
                                    <div class="control-group">
                                        <label class="control-label">Details</label>
                                        <div class="controls">
                                            <input type="text" name="detail" >
                                            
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
























































































































































