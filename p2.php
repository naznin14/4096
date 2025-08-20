<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greate Number</title>
</head>
<body>
<?php

$num1 = 10;
$num2 = 20;
$num3 = 30;

echo "Numbers Are:", $num1, ",", $num2, ",", $num3;
echo "<br><br>Maximum value: ", max($num1, $num2, $num3);
echo "<br><br>Minimum value: ", min($num1, $num2, $num3);
?>

</body>
</html>