<div id="sidebar"><a href="../" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a><ul>
    <li class="active"><a href="./"><i class="icon icon-home"></i> <span>Dashboard</span></a> </li>
    <li> <a href="./?app=inscription"><i class="icon icon-inbox"></i> <span>Inscription</span></a> </li>
    <li><a href="./?app=eleves"  class="liste"><i class="icon icon-th"></i> <span>Liste Des Classes</span></a></li>
  
    <li><a href="./?app=paiement"><i class="icon icon-fullscreen"></i> <span>Paiement</span></a></li>
  
  </ul>
</div>

















      <div class="card-body">
        <div id="exampleModalPopovers" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalPopoversLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
           
         
              <div class="modal-body">
               <p><center>LISTER PAR CLASSES</center></p>
               <form class="form-horizontal" method="post" action="./?app=eleves&c=Lister">
                                
                                <div class="control-group">
                <label class="control-label">Modules</label>
                <div class="controls">
                  <select name="classe">
                  <?php
                  $req_c="SELECT * FROM classe where etat=1 order by classe asc";
                  $exe_c=$bdd->query($req_c);
                  $row_c=$exe_c->rowcount();
                   if($row_c!=0){
                     while($line_c=$exe_c->fetch(PDO::FETCH_ASSOC)){
                       extract($line_c);
                       $ids_c=$line_c['id'];
                       $nom_c=$line_c['classe'];
                       echo"
                         <option>
                         $nom_c
                         </option>
                         
                       ";
                     }
                   }
                  ?>

                  </select>
                </div>
              </div>
             
                                   
                                   
                                
              <div class="modal-footer">
                <button type="reset" class="btn  btn-secondary" data-dismiss="modal">Annuler</button>
                <button  type="submit" name="imprime" value="Imprimer" class="btn  btn-primary">Enregistrer</button>
              </div>     
               
             </div>
              
              </form>

            </div>
          </div>
        </div>
      </div>


































           
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <script>
              $(document).ready(function(){
	$(document).on('click', '.liste', function(){
		var id=$(this).val();

 
		$('#exampleModalPopovers').modal('show');
         

    $tr= $(this).closest('tr');

    var data= $tr.children("td").map(function() {
       return $(this).text();
    }).get();

    console.log(data);

    $('#id_up').val(data[0]);


	});
});
            </script>