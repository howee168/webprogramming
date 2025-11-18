<h2>Topic 2.4: Strings and Arrays</h2>

<hr>
<h3>2.4.2 String Variables (Single vs. Double Quotes)</h3>
<?php
 $var = "World";
echo "<p>Double quotes interpret the variable: <strong>\"Hello $var!\"</strong></p>";
echo "<p>Single quotes treat it literally: <strong>'Hello $var!'</strong></p>";
?>

<hr>
<h3>2.4.4 String Functions</h3>
<?php
 $phrase = "The quick brown fox jumps over the lazy dog";
echo "<p>Original phrase: \"$phrase\"</p>";
echo "<ul>";
echo "<li><strong>strlen(\$phrase):</strong> " . strlen($phrase) . " characters.</li>";
echo "<li><strong>strpos(\$phrase, 'fox'):</strong> Found at position " . strpos($phrase, 'fox') . ".</li>";
echo "<li><strong>strstr(\$phrase, 'jumps'):</strong> \"" . strstr($phrase, 'jumps') . "\"</li>";
echo "<li><strong>substr(\$phrase, 10, 5):</strong> \"" . substr($phrase, 10, 5) . "\"</li>";
echo "</ul>";
?>

<hr>
<h3>2.4.5 Modify Strings (Concatenation, Splitting)</h3>
<?php
 $txt1 = "Hello";
 $txt2 = "Universe";
 $fullText = $txt1 . " " . $txt2;
echo "<p><strong>Concatenation:</strong> $fullText</p>";

 $email = "user@example.com";
 $parts = explode("@", $email);
echo "<p><strong>Splitting '$email' with explode('@'):</strong></p>";
echo "<pre>";
var_dump($parts);
echo "</pre>";
?>

<hr>
<h3>2.4.6 & 2.4.7 Array Types</h3>
<?php
// Numeric Array
 $cars = ["Volvo", "BMW", "Toyota"];
echo "<h4>Numeric Array:</h4>";
echo "<pre>";
var_dump($cars);
echo "</pre>";

// Associative Array
 $age = ["Peter" => "35", "Ben" => "37", "Joe" => "43"];
echo "<h4>Associative Array:</h4>";
echo "<pre>";
var_dump($age);
echo "</pre>";

// Multidimensional Array
 $employees = [
    ["John", "Doe", "Sales"],
    ["Jane", "Smith", "Marketing"],
    ["Peter", "Jones", "Engineering"]
];
echo "<h4>Multidimensional Array:</h4>";
echo "<pre>";
var_dump($employees);
echo "</pre>";
?>

<hr>
<h3>2.4.9 Modify Array Elements</h3>
<?php
 $numbers = [4, 2, 11, 6, 22];
echo "<h4>Original Array:</h4>";
echo "<pre>";
print_r($numbers);
echo "</pre>";

echo "<h4>Sorting with sort() (ascending):</h4>";
sort($numbers);
echo "<pre>";
print_r($numbers);
echo "</pre>";

echo "<h4>Adding to end with array_push():</h4>";
array_push($numbers, 99);
echo "<pre>";
print_r($numbers);
echo "</pre>";

echo "<h4>Sum of array with array_sum():</h4>";
echo "<p>" . array_sum($numbers) . "</p>";
?>