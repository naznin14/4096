<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>print loop</title>
</head>
<body>
<?php
echo "<h1>Using While Loop:</h1>";
$i = 15; 
while ($i <= 20) { 
    echo $i . "<br>"; 
    $i++; 
}
?>
<?php
echo "<h2>Using DoWhile Loop:</h2>";
$j = 15; 
do {
    echo $j . "<br>"; 
    $j++; 
} while ($j <= 20); 
?>
</body>
</html>