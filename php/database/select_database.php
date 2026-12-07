<?php
$conn=mysqli_connect("localhost","root","");
if(!$conn)
{
echo "could not connected".mysqli_connect_error();
}
else
{
echo "connected successfully <br> ";
}
mysqli_select_db($conn,'test');
echo "database selected";
mysqli_close($conn);
?>
