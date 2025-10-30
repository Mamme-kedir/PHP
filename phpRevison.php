<?php 
//Basic structure.
echo "Hello World!"."<br>";
ECHO "Hello World!"."<br>";
eChO "Hello World!"."<br>";

echo "------------------------------------------------------------------------"."<br>";


//Case sensitivity.
//Remember that u define the variable and u have to call exactly the same variable u declared because they are case sensitive. 
$color = "red";
echo "My car is " . $color . "<br>";
echo "My house is " . $COLOR . "<br>";//won't display the color type coz of the difference in name(case sensitivity)
echo "My boat is " . $coLOR . "<br>";

//Comments.

//two types of comments, this 
#And this
/*and this is multiple-line comment*/

//Variables.
//declared using the dollar sign($)
//"PHP is a loosely typed language" u just have to declare and php will determine the type
$txt = "Hello World!" ."<br>";
$x = 5 ."<br>";
$y = 10.2  ."<br>";

/*Rules for PHP variables:
	-A variable starts with the $ sign, followed by the name of the variable
	-A variable name must start with a letter or the underscore character
	-A variable name cannot start with a number
	-A variable name can only contain alpha-numeric characters and underscores (A-z, 0-9, and _ )
	-Variable names are case-sensitive ($age and $AGE are two different variables)
*/


?>
