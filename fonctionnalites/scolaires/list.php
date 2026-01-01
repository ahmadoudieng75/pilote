



		<div id="content-header">
			<div id="breadcrumb">
				<a href="#" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
				<a href="#" class="current">Widgets</a>
			</div>

			
		
			<div class="container-fluid">
            	<div class="row-fluid">



<div class="card-header">
                        <h5><a href="./?app=scolaires&c=Ajouter" class="btn btn-danger">Lister</a></h5>
                    </div>
<div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        
                    </div>
                    <div class="card-body table-border-style">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                   
                    <th> <div class="widget-title">
								<span class="icon">
									<i class="icon-info-sign"></i>									
								</span>
								<button class="btn btn-success"><a href="./?app=acces&c=Lister"  style="color: white;"> lister tout années scolaires</a></button>
                                <button class="btn btn-warning">ajouter une scolaires</button>
                              
                              
                             
							</div></th>
             
                    <th>Actions</th>
                                    </tr>
                                </thead>
                                <?php  

$req_list="SELECT * FROM configuration ";
$exe_list=$bdd->query($req_list);
$row=$exe_list->rowCount();
if($row!=0){
  while($line_list=$exe_list->fetch(PDO::FETCH_ASSOC)){
    extract($line_list);
    $id=$line_list['id'];
  

?>
                                <tbody>
                                    <tr>
                                
                
                    <td><?php echo $line_list['annee'] ?></td>
           
                   
                    <td>
                    
                   

                    <?php  
                      
                      if($line_list['etat']==0){
                          echo"
                          <button  type='button'  class='btn btn-danger delete' >Off</button>
                          ";
                      }else{
                        echo"
                        <button  type='button'  class='btn btn-success delete' >On</button>
                        ";
                      }
                    ?>
                    
                   
                        
 
                        
                        </td> 
                                    </tr>
                                    <?php }} ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
       

                
            </div>
            </div>
</div>












            <div class="card-body">
						<div id="exampleModalCenter" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
							<div class="modal-dialog modal-dialog-centered" role="document">
								<div class="modal-content">
								
									<div class="modal-body" style="text-align:center;justify-content:center;">
                  <form method="POST" action="./exe/state/state_scolaires.php">
                  <input type="hidden" name="id_up" id="id_up">
										<h5 class="mb-0">Voulez-vous changez l'année</h5>
									</div>
									<div class="modal-footer" style="text-align:center;justify-content:center;">
										<button type="button" class="btn  btn-secondary" data-dismiss="modal">Close</button>
										<button type="submit" class="btn  btn-primary">changer</button>
									</div>
                          </form>
								</div>
							</div>
						</div>
            </div>

<!-- delete -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script>
              $(document).ready(function(){
	$(document).on('click', '.delete', function(){
		var id=$(this).val();

 
		$('#exampleModalCenter').modal('show');
         

    $tr= $(this).closest('tr');

    var data= $tr.children("td").map(function() {
       return $(this).text();
    }).get();

    console.log(data);

    $('#id_up').val(data[0]);


	});
});
            </script>

<!-- ----------------------------------- -->