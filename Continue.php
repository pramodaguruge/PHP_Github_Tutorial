<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $y = 14;
    while ($y<100){
        $y++;
        if($y==20) continue;
        echo $y . "<br>";

    }
    
    ?>
</body>
</html>