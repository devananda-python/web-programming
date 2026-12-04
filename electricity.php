
<html>
<body>
<h2>Electricity Bill</h2>

<form method="post">
Name: <input type="text" name="name" required>
<br><br>

Consumer ID: <input type="text" name="cid" required>
<br><br>

Units: <input type="number" name="units" min="0" required>
<br><br>

<input type="submit" name="generate" value="Generate Bill">
</form>

<?php
if(isset($_POST['generate']))
{
    $name = $_POST['name'];
    $cid = $_POST['cid'];
    $u = (int)$_POST['units'];

    if($u <= 250)
    {
        $energy = min($u,50)*3.35 +
        max(0,min($u-50,50))*4.25 +
        max(0,min($u-100,50))*5.35 +
        max(0,min($u-150,50))*7.20 +
        max(0,$u-200)*8.50;

        if($u<=50) $other=50;
        else if($u<=100) $other=85;
        else if($u<=150) $other=105;
        else if($u<=200) $other=140;
        else $other=160;
    }
    else
    {
        if($u<=300) {$rate=6.75; $other=220;}
        else if($u<=350) {$rate=7.60; $other=240;}
        else if($u<=400) {$rate=7.95; $other=260;}
        else if($u<=500) {$rate=8.25; $other=285;}
        else {$rate=9.20; $other=310;}

        $energy=$u*$rate;
    }

    $payable=$energy+$other;

    $due=date('d-m-Y',strtotime('+15 days'));
    $dis=date('d-m-Y',strtotime('+30 days'));

    echo "<h3>Electricity Bill Details</h3>";
    echo "Name: $name <br>";
    echo "Consumer ID: $cid <br>";
    echo "Units Consumed: $u <br>";
    echo "Energy Charge: Rs.".round($energy,2)."<br>";
    echo "Other Charges: Rs.$other<br>";
    echo "Total Payable: Rs.".round($payable,2)."<br>";
    echo "Due Date: $due<br>";
    echo "Disconnect Date: $dis<br><br>";

    echo "<a href='https://pg.kseb.in/'>Pay Online</a>";
}
?>
</body>
</html>

