<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $x =5; //global scope
    function my_Test(){
        //Using X in my_Test inside is wrong

        global $x;
        echo "<p>Variable X inside function is: $x </p>";
    }
    my_Test();

    echo "<P>Variable X Outside the function is : $x</P>";

    
    ?>
</body>
</html>