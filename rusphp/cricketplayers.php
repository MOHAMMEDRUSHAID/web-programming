<html>
<head>
<title>student details</title>
</head>
<body>
<h2>LIST OF CRICKET PLAYERS</h2>
<?php
$players=array("NAFIH(MAIN)","RUSHIE","NIKK SACHIN","NASIM(DOUBLE MAIN)","AMEEQUE(ALL ROUNDER)");
echo"<table border='1'>";

echo"<tr>";
echo"<th>SI.No</th>";
echo"<th>PLAYERS OF THE YEAR</th>";
echo"</tr>";

for($i=0;$i<count($players);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$players[$i]."</td>";
echo"</tr>";
}


echo"</table";
?>
</body>
</html>
