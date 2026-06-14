<?php

$tel=$_POST['tel'];
$dt=$_POST['dt'];
$cnx= mysqli_connect("localhost","root","","bd3");

$req1 = "select * from reclamation where telclt='$tel' and etat='N'" ;
$res=mysqli_query($cnx,$req1);
if (mysqli_num_rows($res)==0){
    die("Aucune réclamation non traitée pour ce client");
} 
$req2 = "update reclamation set etat='O' , daterep='$dt' where telclt='$tel' and etat='N'" ;
mysqli_query($cnx,$req2);
if (mysqli_affected_rows($cnx)>0){
    echo("Reusssie avec succès");
} 

?>