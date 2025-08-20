<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MONTH</title>
</head>
<body>
<?php
$currentMonthNumber = date("n"); 

if ($currentMonthNumber == 1) {
    echo "Current Month: January";
} elseif ($currentMonthNumber == 2) {
    echo "Current Month: February";
} elseif ($currentMonthNumber == 3) {
    echo "Current Month: March";
} elseif ($currentMonthNumber == 4) {
    echo "Current Month: April";
} elseif ($currentMonthNumber == 5) {
    echo "Current Month: May";
} elseif ($currentMonthNumber == 6) {
    echo "Current Month: June";
} elseif ($currentMonthNumber == 7) {
    echo "Current Month: July";
} elseif ($currentMonthNumber == 8) {
    echo "Current Month: August";
} elseif ($currentMonthNumber == 9) {
    echo "Current Month: September";
} elseif ($currentMonthNumber == 10) {
    echo "Current Month: October";
} elseif ($currentMonthNumber == 11) {
    echo "Current Month: November";
} elseif ($currentMonthNumber == 12) {
    echo "Current Month: December";
} else {
    echo "Error: Could not determine current month.";
}
?>
</body>
</html>