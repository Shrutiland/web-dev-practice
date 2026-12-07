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
mysqli_close($conn);
?>
