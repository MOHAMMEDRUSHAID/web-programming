<html>
<head>
<title>ELECTRICITY BILL </title>
</head>
<body>
<h1>ELECTRICITY BILL CALCULATION</h1>
<table border ="2">
<tr>
<th>UNITS</th>
<th>Bill Calculation</th>
</tr>

<tr>
<td>upto 100</td>
<td>$1.50</td>
</tr>

<tr>
<td>101-200</td>
<td>$2.50</td>
</tr>

<tr>
<td>201-300</td>
<td>$4.00</td>
</tr>

<tr>
<td>above 300</td>
<td>$5.00</td>
</tr>
</table>
<br>

<form method="POST" action="">

Name:<input type="text" name="name"><br><br>
Units:<input type="number" name="units"><br><br>
<button type="submit">Calculate</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$name = $_POST['name'] ?? '';
$units = (int)$_POST['units']?? 0;




if($units <=100)
{
$bill=$units*1.50;
}

elseif($units <=200)
{
$bill=(100*1.5) + ($units-100)*2.5;
}

elseif($units <=300)
{
$bill=(100*1.5)+(100*2.5)+($units-200)*4;
}

else
{
$bill=(100*1.5)+(100*2.5)+(100*4)+($units-300)*5;
}
echo"<center><div style='border:3px solid black; width:300px; padding:10px; background-color:red;  text-align:center;'><b>KSRTC RED BUS</b>	<br>Name:".$name;

echo"<br>Units:".$units;
echo"<br>Electricty Bill:".$bill."</center></div>";   
}
?>




</body>
</html>