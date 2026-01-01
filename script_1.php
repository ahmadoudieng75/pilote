<script src='./js/sweetalert.min.js'></script>
<?php
  if(isset($succes_conect) && $succes_conect!=''){


?>
    <script>
    swal({
    title: 'Bienvenue sur Espace de travaille !',
    text: 'enregistrement reussi',
    icon: 'success',
    button: 'Ok',
  
  });
  </script>

  <?php } ?>

