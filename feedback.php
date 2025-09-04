<?php
$n=$_GET['na'];
$e=$_GET['email'];
$m=$_GET['mess'];
$dbcnx=mysqli_connect("localhost","root","","feedback");
if(!$dbcnx)
{
echo("Unable to connect to data base");
exit();
}
//mysqli_select_db($dbcnx,"feedback");
$sql="insert into feedback value('".$n."','".$e."','".$m."')";
//echo($sql);
echo "<center><img src='img/tfb.jpg' alt='photo'></center>";
mysqli_query($dbcnx,$sql);
?>