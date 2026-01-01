  <?php
if(isset($_GET['id'])){
    $ids=$_GET['id'];

    $nom="";
    $captions="";
    $detail="";
     $sql="SELECT * FROM module where id='".$ids."' and delettable=0 ";
     $exe=$bdd->query($sql);
     $row=$exe->rowCount();
 
     if($row!=0){
         $line=$exe->fetch(PDO::FETCH_ASSOC);
         extract($line);
 
         $nom=$line['nom_module'];
         $captions=$line['diminutif'];
         $detail=$line['detail'];
     
 
     }
?>
  
  <!--start breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Forms</div>
            <div class="ps-3">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 align-items-center">
                  <li class="breadcrumb-item"><a href="javascript:;"><ion-icon name="home-outline"></ion-icon></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">Form Layouts</li>
                </ol>
              </nav>
            </div>
            <div class="ms-auto">
              <div class="btn-group">
                <button type="button" class="btn btn-outline-primary">Settings</button>
                <button type="button" class="btn btn-outline-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	<a class="dropdown-item" href="javascript:;">Action</a>
                  <a class="dropdown-item" href="javascript:;">Another action</a>
                  <a class="dropdown-item" href="javascript:;">Something else here</a>
                  <div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>
                </div>
              </div>
            </div>
          </div>
          <!--end breadcrumb-->

          <div class="row">
            <div class="col-xl-8 mx-auto">
            <div class="card">
                <div class="card-body">
                  <div class="border p-3 rounded">
                  <h6 class="mb-0 text-uppercase"><a href="./?app=Modules&c=Lister" class="btn btn-danger">Lister</a></h6>
                  <hr>
                  <form class="row g-3" method="POST" action="./exe/edit/update_module.php">
                  <input type="hidden" name='id' class="form-control" value='<?php echo $ids; ?>' id="exampleInputPassword1" placeholder="Password">
                    <div class="col-12">
                      <label class="form-label">Nom Module</label>
                      <input type="text" class="form-control" value='<?php echo $nom; ?>' name="nom_module">
                    </div>
                    <div class="col-12">
                      <label class="form-label">dimunitifs</label>
                      <input type="text" class="form-control"value='<?php echo $captions; ?>' name="diminutif">
                    </div>
                    <div class="col-12">
                      <label class="form-label">Details</label>
                      <textarea class="form-control" rows="4" value='<?php echo $detail; ?>' cols="4" name="detail"></textarea>
                    </div>
                    <div class="col-12">
                      <div class="d-grid">
                        <button type="submit" class="btn btn-danger">Sign in</button>
                      </div>
                    </div>
                  </form>
                </div>
                </div>
              </div>
  
              
            </div>
          </div>


<?php
}else{

}

?>