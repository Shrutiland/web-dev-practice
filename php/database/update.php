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
$dis="update student set name='ram krishna' where id=1";
$result=mysqli_query($conn,$dis);
if($result)
{
echo "data uodated  successfully";
}
else
{
echo "data updation failed".mysqli_connect_error();
}
mysqli_close($conn);
?>
