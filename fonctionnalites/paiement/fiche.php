























<?php
include('../../config/config.php');

include('../../XPDF/fpdf.php');










if(isset($_POST['payer'])){


    $error=[];
    if(empty($_POST['prix']) || empty($_POST['go'])){
      echo "
   
      <script type='text/javascript'>
      alert('Champ du prix ou mois est vide');
      window.location.href='../../?app=paiement';
      </script>
     "; die();
  }else{
            
    $ann=$_POST['annee'];
    $date= date('y/m/d h:i:s');
    $id_elv=$_POST['id_el'];
    $succes='';
    foreach($_POST['go'] as $moo){
      $requet=$bdd->prepare("Insert INTO paiement(id,id_eleve,date_enreg,mois_paie,annee)
  
      VALUES(:id,:id_eleve,:date_enreg,:mois_paie,:annee)");
      $requet->bindValue('id','',PDO::PARAM_INT);
$requet->bindValue('id_eleve',$id_elv,PDO::PARAM_INT);
$requet->bindValue('date_enreg',$date);
$requet->bindValue('mois_paie',$moo,PDO::PARAM_STR);
$requet->bindValue('annee',$ann,PDO::PARAM_STR);
    
$requet->execute() or die(print_r($requet->errorInfo()));
$succes="Paiement effectuer avec success !";
  
    }
?>
     
<?php
if(isset($succes) && $succes!=""){


    $req_paie="SELECT * FROM eleve where id='".$id_elv."'";
    $exe_paie=$bdd->query($req_paie);

    $row_paie=$exe_paie->rowCount();
    if($row_paie!=0){
        $line_paie=$exe_paie->fetch(PDO::FETCH_ASSOC);
        extract($line_paie);
    }
    

     class myPDF extends FPDF{
    
        function header(){
              $this->image('logo.jpg',2,2);
              $this->SetFont('Arial','B',14);
              $this->Cell(195,5,'Facture Eleves NFE2115110013',0,0,'C');
              $this->Ln();
              $this->Ln();
              $this->SetFont('Times','',12);
              $this->Cell(286,10,'Ecoles Privees Thierno Ndiaye Barro',0,0,'C');
              $this->Ln();
              $this->SetFont('Times','',12);
              $this->Cell(286,1,'Adresse. Bagdad Rue 152 12',0,0,'C');
              $this->Ln();
              $this->SetFont('Times','',12);
              $this->Cell(286,10,'TEL: 44 463 35 63 / Fax: 20 254 45 54',0,0,'C');
              $this->Ln(30);
        }

        function footer(){
            $this->SetY(-15);
            $this->SetFont('Arial','',8);
            $this->Cell(0,10,'Page'.$this->PageNo().'/(nb)',0,0,'C');

        }

 

        function viewTable($bdd,$classe){
            $this->SetFont('Times','',12);
           
            }
             
        }
     


    $pdf = new myPDF();
    $pdf->AliasNbPages();
     $pdf->AddPage('L','A5',0);
     $pdf->SetFont('Times','',18);
     $pdf->Ln(-1);
     $pdf->cell(132,6,"La presence fait etat du paiement de l'eleve:  ",0,0,'C');
 
     $pdf->Ln(10);
     $pdf->cell(190,6,"Monsieur ".$line_paie['prenom']." ".$line_paie['nom']." ayant le numero CO41SG4  ",0,0,'C');
     $pdf->Ln(10);
     $pdf->cell(155,6,"Inscrit en Colleges 2eme annees Cycles d'integration   ",0,0,'C');
    
     $pdf->Ln(10);

     $pdf->cell(78,6,"Les droits compris sont:",0,0,'C');

     $pdf->Ln(10);

     $pdf->cell(45,6,"*MOIS PAYER",0,0,'C');
    
     $pdf->Ln(10);
     foreach($_POST['go'] as $moo){
     $pdf->cell(45,6,"$moo",0,0,'C');
      
    
    
     }
     $pdf->SetFont('Arial','B',13);
     $pdf->cell(85,6,"montant total paye: 12000 MRU",0,0,'C');


     $pdf->Ln();
     $pdf->SetFont('Arial','B',9);
     $pdf->cell(295,6,"Fait a Nouadhibou le, 15/06/2022",0,0,'C');
     $pdf->Ln();
     $pdf->cell(295,6,"La direction",0,0,'C');
     $pdf->Ln();
  

   

     
 
     $pdf->Output();
    }
}



}

?>







   