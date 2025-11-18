<h2>Topic 2.5: PHP Functions</h2>

<hr>
<h3>2.5.2 User-Defined Functions</h3>
<p>A simple function with no arguments.</p>
<?php
function sayHello() {
    echo "<p>Hello there! This is from a function.</p>";
}
sayHello();
?>

<p>A function that takes arguments.</p>
<?php
function greetUser($name, $timeOfDay) {
    echo "<p>Good $timeOfDay, $name!</p>";
}
greetUser("Alice", "morning");
greetUser("Bob", "evening");
?>

<p>A function that returns a value.</p>
<?php
function calculateArea($width, $height) {
    return $width * $height;
}
 $area = calculateArea(10, 5);
echo "<p>The area of a 10x5 rectangle is: <strong>$area</strong></p>";
?>

<hr>
<h3>2.5.4 Global & Local Variable Scope</h3>
<?php
 $x = 100; // Global scope

function testScope() {
    $y = 50; // Local scope
    echo "<p>Inside function, local variable y is: $y</p>";
    // echo $x; // This would show an error because $x is not accessible here.
}
testScope();

echo "<p>Outside function, global variable x is: $x</p>";
// echo $y; // This would show an error because $y is not accessible here.

function modifyGlobal() {
    global $x; // Use the 'global' keyword to access the global variable
    $x = $x + 10;
    echo "<p>Inside function, after modifying global x, it is now: $x</p>";
}
modifyGlobal();
echo "<p>Outside function, after modification, global x is now: <strong>$x</strong></p>";
?>

<hr>
<h3>2.5.5 Include Function</h3>
<p>This entire page is built using the <code>include</code> function. The header and footer you see are separate files (<code>header.php</code> and <code>footer.php</code>) that are included on every page. This makes the site easier to maintain.</p>
<p>For example, the year in the footer is generated dynamically:</p>
<?php
echo "<p>The current year is: " . date("Y") . "</p>";
?>
/*

Here are comprehensive notes organized from the three PHP programming documents:

---

### **Topic 2.3: PHP Fundamentals**
#### **2.3.1 How PHP Scripts Work**
1. Browser sends request to server (e.g., Apache).
2. Server routes `.php` files to PHP interpreter.
3. PHP processes code → generates HTML.
4. HTML sent to browser (PHP code hidden).

#### **2.3.2 Basic PHP Syntax**
- **Tags**: `<?php ... ?>` (standard), `<? ... ?>` (short tag; enable via `short_open_tag = On` in `php.ini`).
- **Statements**: End with semicolon `;`.
- **Placement**: Can be embedded anywhere in HTML.

#### **2.3.3 Embedding PHP in HTML**
```html
<html>
<body>
  <?php echo "Hello World"; ?>
</body>
</html>
```

#### **2.3.4 Statements & Comments**
- **Comments**: 
  - Single-line: `// comment`
  - Multi-line: `/* comment */`
- **Example**:
  ```php
  // Single-line comment
  echo "F5224<br>";
  /* Multi-line
     comment block */
  echo "Web Programming";
  ```

#### **2.3.5 Variables**
- **Syntax**: `$variableName = value;`
- **Rules**:
  - Start with `$` followed by letter/underscore.
  - Case-sensitive (`$name ≠ $Name`).
  - No spaces/special chars except `_`.
- **Valid**: `$email`, `$how12`  
- **Invalid**: `$fang-spotteed`, `alien`

#### **2.3.6 Superglobal Variables**
- Predefined variables accessible everywhere (e.g., `$_GET`, `$_POST`, `$_SESSION`).

#### **2.3.7 Data Types**
| Type         | Description                     |
|--------------|---------------------------------|
| Integer      | Whole numbers (e.g., 42)        |
| Float        | Decimal numbers (e.g., 3.14)    |
| String       | Characters in quotes (`'` or `"`) |
| Boolean      | `TRUE`/`FALSE`                  |
| Array        | Collection of values            |
| Object       | Instance of a class             |
| Null         | No value                        |

#### **2.3.8 Operators**
- **Arithmetic**: `+`, `-`, `*`, `/`, `%`, `++`, `--`
- **Comparison**: `==`, `===`, `!=`, `<>`, `>`, `<`, `>=`, `<=`
- **Logical**: `&&` (AND), `||` (OR), `!` (NOT)
- **Concatenation**: `.` (e.g., `$txt1 . " " . $txt2`)
- **Example**:
  ```php
  $x = 4;
  echo --$x; // Output: 3
  ```

#### **2.3.9 Constants**
- **Syntax**: `define("NAME", value);`
- **Rules**:
  - Case-sensitive (convention: UPPERCASE).
  - Cannot be changed after definition.
- **Example**:
  ```php
  define("TAXRATE", 0.2);
  echo TAXRATE; // Output: 0.2
  ```

#### **2.3.10 Control Structures**
- **Conditional**:
  ```php
  if ($score >= 90) {
    echo "Excellent";
  } elseif ($score >= 70) {
    echo "Good";
  } else {
    echo "Try again";
  }
  ```
- **Loops**:
  ```php
  // While Loop
  while ($i <= 5) {
    echo $i++;
  }
  
  // For Loop
  for ($i=1; $i<=5; $i++) {
    echo $i;
  }
  
  // Foreach Loop (for arrays)
  foreach ($array as $value) {
    echo $value;
  }
  ```

---

### **Topic 2.4: Strings & Arrays**
#### **2.4.1 Strings**
- Sequence of characters in single (`'`) or double (`"`) quotes.
- **Double vs Single Quotes**:
  - Double quotes parse variables: `echo "$var test";` → Uses `$var`'s value.
  - Single quotes treat literally: `echo '$var test';` → Outputs `$var test`.

#### **2.4.2 String Functions**
| Function | Purpose | Example |
|----------|---------|---------|
| `strlen()` | String length | `strlen("Hello")` → 5 |
| `strpos()` | Find position | `strpos("Hello", "e")` → 1 |
| `strstr()` | Find substring | `strstr("name@domain.com", "@")` → `@domain.com` |
| `substr()` | Extract substring | `substr("Hello", 1, 3)` → `ell` |

#### **2.4.3 String Manipulation**
- **Concatenation**: `.` operator:
  ```php
  $txt1 = "Hello";
  $txt2 = "World";
  echo $txt1 . " " . $txt2; // Output: Hello World
  ```
- **Splitting**: `explode()`:
  ```php
  $str = "one,two,three";
  print_r(explode(",", $str)); // Array: [0] => one, [1] => two, [2] => three
  ```
- **Comparing**: `strcmp()` (case-sensitive), `strcasecmp()` (case-insensitive).

#### **2.4.4 Arrays**
- **Types**:
  - **Numeric**: Indexed by numbers (`$colors = ["Red", "Green"]`).
  - **Associative**: Key-value pairs (`$age = ["Peter" => 35]`).
  - **Multidimensional**: Nested arrays (`$cars = [["Volvo", 22], ["BMW", 15]]`).
- **Looping**:
  ```php
  // Numeric Array
  foreach ($colors as $color) {
    echo $color;
  }
  
  // Associative Array
  foreach ($age as $key => $value) {
    echo "$key: $value";
  }
  ```

#### **2.4.5 Array Functions**
| Function | Purpose | Example |
|----------|---------|---------|
| `count()` | Count elements | `count($array)` |
| `sort()` | Sort ascending | `sort($numbers)` |
| `array_push()` | Add to end | `array_push($arr, "value")` |
| `array_pop()` | Remove last | `array_pop($arr)` |
| `array_sum()` | Sum values | `array_sum([1, 2, 3])` → 6 |

---

### **Topic 2.5: PHP Functions**
#### **2.5.1 Function Types**
- **Built-in**: Predefined (e.g., `date()`, `strlen()`).
- **User-defined**: Custom blocks of reusable code.

#### **2.5.2 Creating Functions**
- **Syntax**:
  ```php
  function functionName($param1, $param2) {
    // Code
    return $value;
  }
  ```
- **Example**:
  ```php
  function add($a, $b) {
    return $a + $b;
  }
  echo add(5, 10); // Output: 15
  ```

#### **2.5.3 Variable Scope**
- **Local**: Accessible only within the function.
- **Global**: Accessible outside functions (use `global $x;` inside function to modify).

#### **2.5.4 Including Files**
- **`include`**: Inserts code from another file (e.g., reusable header/footer).
  ```php
  include "header.php";
  ```

#### **2.5.5 Key Examples**
- **Date Function**:
  ```php
  echo date("Y-m-d"); // Current date
  ```
- **Include Structure**:
  ```php
  // index.php
  include "header.php";
  include "menu.php";
  // Content here
  include "footer.php";
  ```

---

### **Key Takeaways**
1. PHP processes server-side → outputs HTML.
2. Variables start with `$`; constants use `define()`.
3. Strings use `.` for concatenation; arrays store multiple values.
4. Functions promote code reuse; `include` modularizes files.
5. Control structures (`if`, `while`, `for`) control script flow. */