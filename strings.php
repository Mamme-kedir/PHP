<?php
$txt = "Hello World!";
echo strlen($txt)," : this is string length"."<br>";
echo str_word_count($txt) ," : this is string word count". "<br>";
echo strrev($txt), " : this is string reverse". "<br>";
echo strpos($txt, "World"), " : this is string position". "<br>";
echo str_replace("World", "People" ,$txt), " : this is string replace". "<br>";
echo "-------------------------------------------------------------------------";//

echo "<h1>This is numbers section</h1>";

$x = 5678.2;
$Y= 59.85;
var_dump(is_int($x));
print "<br>";
var_dump(is_int($y));
$z = 10.365;
$a = "hello!";
print "<br>";
var_dump(is_float($z)); 
print "<br>";
var_dump(is_numeric($x));
print "<br>";
var_dump(is_numeric($a));
print "<br>";
$int_cast = (int)$Y;
$float_cast = (float)$x;
echo $int_cast. "<br>";
echo $float_cast;
?>
