<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <?php
    $RDBMS=40;
    $php=60;
    $java=65;
    $DS=76;
    $OS=77;

    ?>
    <h1>Marksheet</h1>

    <table class ="table table-border">
        <tr>
            <th>Subjects</th>
            <th>Marks</th>
            <br>
        </tr>
        <tr>
            <td> RDBMS </td>
            <td> <?php echo $RDBMS=40;?> </td>  
        </tr>
        <tr>
            <td> PHP </td>
            <td> <?php echo $PHP=60;?> </td>  
        </tr>
        <tr>
            <td> JAVA </td>
            <td> <?php echo $JAVA=55;?> </td>  
        </tr>
        <tr>
            <td> DS </td>
            <td> <?php echo $DS=70;?> </td>  
        </tr>
        <tr>
            <td> OS </td>
            <td> <?php echo $OS=68;?> </td>  
        </tr>
        <tr>
            <td> Total </td>
            <td> <?php echo $RDBMS+$PHP+$java+$DS+$OS?> </td>  
        </tr>
        <tr>
            <td> PR </td>
            <td> <?php echo $RDBMS+$PHP+$java+$DS+$OS%5?> </td>  
        </tr>
</body>
</html>