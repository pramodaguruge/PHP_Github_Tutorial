<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $favfruit = "Apple";
    switch($favfruit){
        case "mango":
        echo "YOur favourite fruit is mango";
        break;

        case "Apple":
         echo "Appple is your favourite fruit";
        break;

        case "Orange":
        echo "Orange is your favourite fruit";
        break;

        case "pine-apple":
        echo "pine-apple is your favourite fruit";
        break;

        default:
        echo "It is not a fruit!";
    }
    ?>
</body>
</html>