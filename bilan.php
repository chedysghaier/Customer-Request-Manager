<?php


$cnx= mysqli_connect("localhost","root","","bd3");

$req1 = "select libelle, count(NumRec) from reclamation R, client Cl, categorie Ca where (R.telclt = Cl.telclt) and (R.idcat = ca.idcat) and etat='N' and year(daterec)=year(now()) group by libelle " ;
$res=mysqli_query($cnx,$req1);


echo("<table border=1 ><tr><th>Categorie</th> <th>Nombre Reclamamtions non traitees</th></tr>");

while($t=mysqli_fetch_row($res))
echo("<tr><td>".$t[0]."</td><td>". $t[1]. "</td></tr>");

?>