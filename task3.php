<?php
session_start();


if (isset($_POST['submit'])) {
    $name = $_POST['username'];
    $budget = $_POST['budget'];

    // Store in session
    $_SESSION['username'] = $name;
    $_SESSION['budget'] = $budget;
}

if (isset($_POST['delete_session'])) {
    session_unset();
    session_destroy();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Task 3 - Session, Functions & Error Handling</title>
</head>

<body>

    <h2>Enter Your Details</h2>

    <form method="POST">
        Name: <input type="text" name="username" required><br><br>
        Budget: <input type="number" name="budget" required><br><br>
        <button type="submit" name="submit">Submit</button>
    </form>

    <br>

    <form method="POST">
        <button type="submit" name="delete_session">Delete Session</button>
    </form>

    <hr>

    <?php


if (isset($_SESSION['username'])) {
    echo "<h3>Welcome, " . $_SESSION['username'] . "! Your budget is " . $_SESSION['budget'] . ".</h3>";
}
?>

    <hr>

    <?php

function recursiveSum($array)
{
    if (empty($array)) {
        return 0;
    }
    return array_shift($array) + recursiveSum($array);
}

$numbers = [10, 20, 30, 40];
echo "<h3>Recursive Sum: " . recursiveSum($numbers) . "</h3>";



function applyDiscount($amount, $callback)
{
    return $callback($amount);
}

$discountFunction = function ($price) {
    return $price * 0.90; 
};

$original = 500;
$discounted = applyDiscount($original, $discountFunction);

echo "<h3>Original Price: $original<br>After Discount: $discounted</h3>";



function divideNumbers($a, $b) {
    try {
        if ($b == 0) {
            throw new Exception("Cannot divide by zero!");
        }
        return $a / $b;
    }
    catch (Exception $e) {
        return "Error: " . $e->getMessage();
    }
    finally {
        echo "<p><i>Division attempt complete.</i></p>";
    }
}

echo "<h3>Division Result: " . divideNumbers(10, 10) . "</h3>";
?>

</body>

</html>