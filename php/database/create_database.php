<?php
$conn=mysqli_connect("localhost","root","");
if(!$conn)
{
echo "could not connected".mysqli_connect_error();
}
else
{
echo "connected successfully";
}
$sql='CREATE database test';
$ret=mysqli_query($conn,$sql);

if(!$ret)
{
echo " <br>could not create database ".mysqli_connect_error();
}
else
{
echo " <br> database test created successfully";
}
mysqli_close($conn);
?>
