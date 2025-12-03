<!DOCTYPE html>
<html>
<head>
    <title>Library Expansion</title>
    <style>
        body {
            font-family: Arial;
            background-color: #dfeef4;
        }
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
            background-color: white;
        }
        th, td {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
            background-color: white;
        }
        h1, h3 {
            text-align: center;
            margin: 5px;
        }
    </style>
</head>
<body>

<?php
$lumber = 150000;
$concrete = 78000;
$drywall = 69000;
$paint = 12000;
$misc = 20000;

$l10 = $lumber * 1.10;
$l15 = $lumber * 1.15;
$l20 = $lumber * 1.20;

$c10 = $concrete * 1.10;
$c15 = $concrete * 1.15;
$c20 = $concrete * 1.20;

$d10 = $drywall * 1.10;
$d15 = $drywall * 1.15;
$d20 = $drywall * 1.20;

$p10 = $paint * 1.10;
$p15 = $paint * 1.15;
$p20 = $paint * 1.20;

$m10 = $misc * 1.10;
$m15 = $misc * 1.15;
$m20 = $misc * 1.20;

$total_est = $lumber + $concrete + $drywall + $paint + $misc;
$total_10 = $l10 + $c10 + $d10 + $p10 + $m10;
$total_15 = $l15 + $c15 + $d15 + $p15 + $m15;
$total_20 = $l20 + $c20 + $d20 + $p20 + $m20;
?>

<h1>Public Library Expansion Project</h1>
<h3>Cost Estimates</h3>

<table>
    <tr>
        <th>Item</th>
        <th>Estimated Cost</th>
        <th>10%</th>
        <th>15%</th>
        <th>20%</th>
    </tr>

    <tr>
        <td>Lumber</td>
        <td><?php echo number_format($lumber, 2); ?></td>
        <td><?php echo number_format($l10, 2); ?></td>
        <td><?php echo number_format($l15, 2); ?></td>
        <td><?php echo number_format($l20, 2); ?></td>
    </tr>

    <tr>
        <td>Concrete</td>
        <td><?php echo number_format($concrete, 2); ?></td>
        <td><?php echo number_format($c10, 2); ?></td>
        <td><?php echo number_format($c15, 2); ?></td>
        <td><?php echo number_format($c20, 2); ?></td>
    </tr>

    <tr>
        <td>Drywall</td>
        <td><?php echo number_format($drywall, 2); ?></td>
        <td><?php echo number_format($d10, 2); ?></td>
        <td><?php echo number_format($d15, 2); ?></td>
        <td><?php echo number_format($d20, 2); ?></td>
    </tr>

    <tr>
        <td>Paint</td>
        <td><?php echo number_format($paint, 2); ?></td>
        <td><?php echo number_format($p10, 2); ?></td>
        <td><?php echo number_format($p15, 2); ?></td>
        <td><?php echo number_format($p20, 2); ?></td>
    </tr>

    <tr>
        <td>Miscellaneous</td>
        <td><?php echo number_format($misc, 2); ?></td>
        <td><?php echo number_format($m10, 2); ?></td>
        <td><?php echo number_format($m15, 2); ?></td>
        <td><?php echo number_format($m20, 2); ?></td>
    </tr>
</table>

<h3 style="text-align:center;">
<?php 
echo "Total: " . number_format($total_est, 2) . " | " . number_format($total_10, 2) . " | " . number_format($total_15, 2) . " | " . number_format($total_20, 2);
?>
</h3>

<p style="text-align:center;">Created by: Divine Olive C. Divinagracia</p>

</body>
</html>
