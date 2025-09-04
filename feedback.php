<<<<<<< HEAD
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
=======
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
>>>>>>> 14f65d86569028da9762e4ae669307207ca93e7c
?>