<html>
<head>
<title>student details</title>
</head>
<body>
<h2>List of S3MCA Students</h2>
<?php
$students=array("NAFIH","RUSHIE","NIKK","NASIM","rush");
echo"<table border='1'>";

echo"<tr>";
echo"<th>SI.No</th>";
echo"<th>STUDENT NAME</th>";
echo"</tr>";

for($i=0;$i<count($students);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$students[$i]."</td>";
echo"</tr>";
}


echo"</table";
?>
</body>
</html>
