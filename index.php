<?php
include 'db.php';
$result = $conn->query("SELECT * FROM expenses");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Expense Tracker</title>
</head>
<body>
<h2>Expense Tracker</h2>
<a href="add.php">Add Expense</a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Amount</th>
        <th>Date</th>
        <th>Action</th>
    </tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['amount']; ?></td>
    <td><?php echo $row['expense_date']; ?></td>

    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } 
?>

</table>
</body>
</html>