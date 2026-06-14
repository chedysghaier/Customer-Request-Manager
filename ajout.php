<?php
$tel=$_POST['telcl'];
$cat=$_POST['cat'];
$desc=$_POST['desc'];

$cnx= mysqli_connect("localhost","root","","bd3");

$req1 = "select telclt from client where telclt='$tel'" ;
$res=mysqli_query($cnx,$req1);
if (mysqli_num_rows($res)==0){
    die("Client n'est pas enregistré");
} 

$req2 = "select * from reclamation where telclt='$tel' and etat='N' ";
$res=mysqli_query($cnx,$req2);
if (mysqli_num_rows($res)<>0){
    die("Client admet une réclamation non encore traitée ");
} 

$dt = date("Y-m-d") ;

$req3 = "insert into reclamation values('','$desc','N','$dt','','$tel','$cat') ";
mysqli_query($cnx,$req3);
if (mysqli_affected_rows($cnx)>0){
    die("Réclamation enregistrée avec succès");
} 


?>