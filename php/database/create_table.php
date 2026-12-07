<?php
$conn=mysqli_connect("localhost","root","","test");
if(!$conn)
{
echo "could not connected".mysqli_connect_error();
}
else
{
echo "connected successfully <br> ";
}
$sql="create table sss
(
s_id int primary key auto_increment,
s_name varchar(30) not null,
s_address varchar(255),
s_marks float(2)
)";
$q=mysqli_query($conn,$sql);
if($q)
{
echo "table created";
}
else
{
echo "error could not able to executed $sql".mysqli_connect_error($conn);
}
mysqli_close($conn);
?>
