

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>hello world</h1>

<!-- A PHP script is executed on the server, and the plain HTML result is sent back to the browser.

A PHP script can be placed anywhere in the document.

A PHP script starts with <?php   ?>: -->


<?php
echo "hello world","hello2";

echo("inside brackets");

print " inside print method";


print("inside print bracket");
// the reserved keywords are insensitive like Echo echo EcHo if IF iF all are same we can use them 
// PHP keywords (e.g. if, else, echo, etc.), classes, functions, and user-defined functions are not case-sensitive.
EcHo "<br> hello";

?> 

<!-- the example below; only the first statement will display the value 
of the $color variable! This is because $color and $COLOR are treated as two different variables: -->
<?php
$color = "red";
echo "My car is $color<br>";
echo "My house is $color";
?>
</body>


</html>