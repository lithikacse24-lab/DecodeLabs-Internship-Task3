<?php
include 'db.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM expenses WHERE id=$id");
$row = $result->fetch_assoc();
if(isset($_POST['update']))
{
$title = $_POST['title'];
$amount = $_POST['amount'];
$date = $_POST['date'];
$sql = "UPDATE expenses
SET title='$title',
amount='$amount',
expense_date='$date'
WHERE id=$id";
$conn->query($sql);
header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Expense</title>
</head>
<body>
<h2>Edit Expense</h2>
<form method="POST">
    Title:
    <input type="text" name="title"
    value="<?php echo $row['title']; ?>">
    <br><br>
    Amount:
    <input type="number" step="0.01"
    name="amount"
    value="<?php echo $row['amount']; ?>">
    <br><br>
    Date:
    <input type="date"
    name="date"
    value="<?php echo $row['expense_date']; ?>">
    <br><br>
    <input type="submit" name="update" value="Update">
</form>
</body>
</html>