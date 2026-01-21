<?php

$hourlyRate = 120;        // hourly rate
$hoursPerDay = 8;
$workingDays = 26;

$grossIncome = $hourlyRate * $hoursPerDay * $workingDays;
$tax = 0;

if ($grossIncome <= 15000) {
    $tax = 0;
    $taxDescription = "No tax applied";
}
elseif ($grossIncome <= 30000) {
    $tax = ($grossIncome - 15000) * 0.05;
    $taxDescription = "5% tax on income above \$15,000";
}
else {
    $tax = (15000 * 0.05) + (($grossIncome - 30000) * 0.10);
    $taxDescription = "5% + 10% tax applied";
}

$netIncome = $grossIncome - $tax;
echo "<h2>Monthly Income Tax Report</h2>";
echo "<hr>";

echo "<p><strong>Hourly Rate:</strong> $hourlyRate</p>";
echo "<p><strong>Working Days:</strong> $workingDays days</p>";
echo "<p><strong>Hours per Day:</strong> $hoursPerDay hours</p>";

echo "<hr>";

echo "<p><strong>Gross Monthly Income:</strong> $" . number_format($grossIncome, 2) . "</p>";
echo "<p><strong>Tax Rule Applied:</strong> $taxDescription</p>";
echo "<p><strong>Tax Amount:</strong> $" . number_format($tax, 2) . "</p>";

echo "<hr>";

echo "<h3>Net Income After Tax</h3>";
echo "<p><strong>$" . number_format($netIncome, 2) . "</strong></p>";
?>
