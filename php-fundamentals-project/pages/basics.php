<h2>Topic 2.3: PHP Programming Concepts</h2>

<hr>
<h3>2.3.2 Basic Syntax & 2.3.3 Embedding PHP in HTML</h3>
<p>Below, PHP is embedded to print a simple message.</p>
<?php echo "<p><strong>Hello from embedded PHP!</strong></p>"; ?>

<hr>
<h3>2.3.4 Statements and Comments</h3>
<p>Comments are ignored by the interpreter. View the source code to see them.</p>
<?php
// This is a single-line comment.
/*
   This is a
   multi-line comment block.
*/
 $statement = "This is a statement executed by PHP.";
echo $statement;
?>

<hr>
<h3>2.3.5 Variables & 2.3.7 Data Types</h3>
<p>Demonstrating different data types and using <code>var_dump()</code> to inspect them.</p>
<?php
 $integerVar = 123;
 $floatVar = 12.34;
 $stringVar = "Hello PHP";
 $booleanVar = true;
 $arrayVar = array("apple", "banana", "cherry");
 $nullVar = NULL;

echo "<pre>";
var_dump($integerVar);
var_dump($floatVar);
var_dump($stringVar);
var_dump($booleanVar);
var_dump($arrayVar);
var_dump($nullVar);
echo "</pre>";
?>

<hr>
<h3>2.3.9 Constants</h3>
<p>A constant's value cannot be changed after it is defined.</p>
<?php
define("SITE_NAME", "PHP Fundamentals Project");
// define("SITE_NAME", "Trying to change"); // This will cause an error if uncommented.
echo "The name of this site is: " . SITE_NAME;
?>

<hr>
<h3>2.3.8 Operators & 2.3.10 Conditional Statements</h3>
<p>Using arithmetic, comparison, and logical operators in an if/else block.</p>
<?php
 $score = 85;
 $bonus = 5;
 $totalScore = $score + $bonus;

echo "<p>Initial Score: $score, Bonus: $bonus, Total Score: $totalScore</p>";

if ($totalScore >= 90 && $score < 100) {
    echo "<p>Result: Excellent!</p>";
} elseif ($totalScore >= 80) {
    echo "<p>Result: Very Good!</p>";
} else {
    echo "<p>Result: Keep trying!</p>";
}
?>

<hr>
<h3>2.3.10 Loops (while, for, foreach)</h3>
<p>Demonstrating different loop types.</p>
<?php
echo "<h4>While Loop:</h4>";
 $i = 1;
while ($i <= 5) {
    echo "While iteration: $i <br>";
    $i++;
}

echo "<h4>For Loop:</h4>";
for ($j = 1; $j <= 5; $j++) {
    echo "For iteration: $j <br>";
}

echo "<h4>Foreach Loop:</h4>";
 $colors = ["Red", "Green", "Blue"];
foreach ($colors as $color) {
    echo "Color: $color <br>";
}
?>