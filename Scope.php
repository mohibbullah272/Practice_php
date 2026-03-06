<?php

// $x = 5;

// function text(){
  
//     echo "the x is global scope variable lets see can i catch it inside a function?  here is x value $x";
//     // ........................................................................................Undefined variable '$x'.
//     // global variable not accessible into a function
// }

// text()

function myTest() {
    static $x = 1; // static scope
    echo $x;
    $x++;
  }
  
  myTest();
  myTest();
  myTest();


?>
