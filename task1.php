<?php

define("APP_NAME", "Expense Calculator");
define("AUTHOR", "Shubha Mandal");


echo "App Name: " . APP_NAME . "<br>";
print "Author: " . AUTHOR . "<br>";
printf("App: %s,  Author: %s<br>", APP_NAME, AUTHOR);


$food_expense = 200;
$transport_expense = 300;
$other_expense = 100;


$total_expense = $food_expense + $transport_expense + $other_expense;
$average_expense = $total_expense / 3;


if ($total_expense > 1000) {
    echo "Budget Exceeded<br>";
} else {
    echo "Within Budget<br>";
}


$expense_range = ($total_expense > 500) ? "High Expense" : "Low Expense";
echo "Expense Range (Ternary): " . $expense_range . "<br>";

switch (true) {
    case ($total_expense > 1000):
        echo "Expense Range (Switch): Budget Exceeded<br>";
        break;
    case ($total_expense > 500):
        echo "Expense Range (Switch): High Expense<br>";
        break;
    default:
        echo "Expense Range (Switch): Low Expense<br>";
        break;
}


function calculateTotalExpense($food_expense, $transport_expense, $other_expense) {
    return $food_expense + $transport_expense + $other_expense;
}


function checkBudget($total) {
    if ($total > 1000) {
        return "Budget Exceeded";
    } else {
        return "Within Budget";
    }
}


$total_from_function = calculateTotalExpense($food_expense, $transport_expense, $other_expense);
echo "Total Expense from function: " . $total_from_function . "<br>";

$budget_status = checkBudget($total_from_function);
echo "Budget Status from function: " . $budget_status . "<br>";

?>