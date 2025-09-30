<?php
if($_POST){
    $n=$_POST['n'];
    if($n>0){
        if($n%2==0){
            echo"The given $n is even <br>";
        }
        else{
            echo"The given $n is odd <br>";
        }
    }
    else{
        echo"This is a negative number";
    }
}




