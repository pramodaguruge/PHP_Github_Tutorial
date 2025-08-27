<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    //Local variable

    function my_test2 (){
        $x = 10;
         echo "This is local variable  $x <br>";
    }
    my_test2();

    echo "This is local variable $x <br>"; //This is not working because  local variable called in global position.
    
    ?>
</body>
</html>