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
$dis="delete from student where name='kranti' ";
$result=mysqli_query($conn,$dis);
if($result)
{
echo "data deleted successfully";
}
else
{
echo "data deletion failed".mysqli_connect_error();
}
mysqli_close($conn);
?>
