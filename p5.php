<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRINT LOOP</title>
</head>
<body>
<?php
echo "Numbers from 5 to 10 using a for loop:\n";
for ($i = 5; $i <= 10; $i++) {
    echo $i . "<br>";
}
?>
<?php
echo "\nNumbers from 5 to 10 using a foreach loop:\n";
$numbers = range(5, 10); 
foreach ($numbers as $number) {
    echo $number . "<br>";
}
?>
    
</body>
</html>