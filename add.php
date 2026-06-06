<?php
include 'db.php';
if(isset($_POST['submit']))
{
$title = $_POST['title'];
$amount = $_POST['amount'];
$date = $_POST['date'];
$sql = "INSERT INTO expenses(title,amount,expense_date)
VALUES('$title','$amount','$date')";
$conn->query($sql);
header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Expense</title>
</head>
<body>
<h2>Add Expense</h2>
<form method="POST">
    <label>Title:</label>
    <input type="text" name="title" required><br><br>
    <label>Amount:</label>
    <input type="number" step="0.01" name="amount" required><br><br>
    <label>Date:</label>
    <input type="date" name="date" required><br><br>
    <input type="submit" name="submit" value="Add">
</form>
</body>
</html>