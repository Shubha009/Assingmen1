<?php

$expenses = [
    "Food" => 400,
    "Transport" => 150,
    "Shopping" => 500
];

echo "<h3>Original Expenses Array</h3>";
print_r($expenses);
echo "<br><br>";


$extra_expenses = [200, 100];
array_push($extra_expenses, 50); 

echo "After array_push: ";
print_r($extra_expenses);
echo "<br>";


$removed = array_pop($extra_expenses);
echo "After array_pop (removed $removed): ";
print_r($extra_expenses);
echo "<br><br>";


$merged_array = array_merge($expenses, $extra_expenses);

echo "Merged Array: ";
print_r($merged_array);
echo "<br><br>";


$total = array_sum($expenses);
echo "Total Expense (array_sum): $total <br><br>";



$expense_string = "100,200,300,400";
$expense_array = explode(",", $expense_string);

echo "Exploded Array: ";
print_r($expense_array);
echo "<br>";

$back_to_string = implode("-", $expense_array);
echo "Imploded String: $back_to_string <br><br>";



$category = "transport";

echo "Uppercase: " . strtoupper($category) . "<br>";
echo "Length: " . strlen($category) . "<br>";
echo "Substring (first 5 letters): " . substr($category, 0, 5) . "<br>";
echo "Replace: " . str_replace("port", "ride", $category) . "<br><br>";



$filename = "expenses.txt";

$file_data = "Food: 300\nTransport: 150\nShopping: 500\n";

file_put_contents($filename, $file_data);  

echo "File created and written successfully.<br><br>";



$additional = "Internet: 200\n";
file_put_contents($filename, $additional, FILE_APPEND);  

echo "<h3>Reading File:</h3>";
echo nl2br(file_get_contents($filename));  
?>