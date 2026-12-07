<?php
$conn=mysqli_connect("localhost","root","","school");
if(!$conn)
{
echo "could not connected".mysqli_connect_error();
}
else
{
echo "connected successfully <br> ";
}
$dis="select * from student";
$result=mysqli_query($conn,$dis);
echo "<table>";
echo "<tr>";
echo '<td>' .'id'.'</td>','<td>'.'name'.'</td>'.'<td>'.'address'.'</td>'.'<td>'.'salary'.'</td>'.'<br>';
echo "<tr>";
while($row=mysqli_fetch_array($result))
{
echo "<td>".$row['name']."</td>"."<td>".$row['address']."</td>"."<td>".$row['salary']."</td>"."</tr>"."<br>";
}
echo "</table>";

mysqli_close($conn);
?>
