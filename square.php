<?php
function square($a,$b){
     echo "square of $a is :".$a*$a;
     echo "<br>square of $b is :".$b*$b;

  
}
function checklarger($a,$b){
    if ($a>$b){
        echo "$a is greater than $b";
    }
   else 
     echo "$b is greater than $a";
}
function oddeven($a,$b){
    if($a%2==0){
        echo "$a is even <br>";
    }
    else echo "$a is odd <br>";
     if($b%2==0){
        echo "$b is even";
    }
    else echo "$b is odd";

}
if(isset($_POST['square'])){
     $number1 = $_POST['num1'];
     $number2 = $_POST['num2'];
    square($number1,$number2);
   
}
if(isset($_POST['large'])){
    $number1=$_POST['num1'];
    $number2=$_POST['num2'];
    checklarger($number1,$number2);
}
if(isset($_POST['oddeven'])){
    $number1=$_POST['num1'];
    $number2=$_POST['num2'];
    oddeven($number1,$number2);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="">
       Enter first number : <input type="number" name="num1">
       <br><br>
        Enter second number : <input type="number" name="num2"><br><br>
        
       <input type="submit" name="large" value=" larger">
       <input type="submit" name="square" value=" square">
       <input type="submit" name="oddeven" value=" check odd even">
       <br>
</form>
</body>
</html>