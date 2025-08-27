<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    //String
   $x ="Hello world"."<br>";
    echo $x . "<br>";
    var_dump($x);
    //integer
    $y = 15;
    echo $y."<br>";
    var_dump($y);
    //Float
    $z = 10.254 ."<br>";
    var_dump($z);
    //Array
    $fruits = array("Apple","Pine-apple","Orange","Mango");
    var_dump($fruits);
    //Object
    class car{
        public $color;
        public $model;
        public function _construct($color,$model){
            $this -> color = $color;
            $this ->model = $model;
        }

        public function message(){
            return "My car is a".$this->color."".$this->model."!"; 
               }
    }
    $myCar = new Car("red","Volvo");
    var_dump($myCar);

    $a =10;
    var_dump($a);
    $a = (string) $a;
    var_dump($a);
    ?>

    
    
    
</body>
</html>