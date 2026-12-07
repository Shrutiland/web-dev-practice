<?php
$conn=mysqli_connect("localhost","root","","school");
if(!$conn)
{
echo "database connected failed".mysqli_connect_error();
}
else
{
echo "data base connected";
}
$dis="insert into student(name,address,salary) values('kranti','ocean',600),('shanti','ktm',900)";
$result=mysqli_query($conn,$dis);
if($result)
{
echo "data inseerted successfully";
}
else
{
echo "data insertion failed".mysqli_error($conn);
}
mysqli_close($conn);
?>
