<?php
include "db.php";


if(isset($_POST['add'])){
    $title = trim($_POST['title']);
    $amount = floatval($_POST['amount']);
    $category = trim($_POST['category']);
    $date = $_POST['date'];

    if($title && $amount && $category && $date){
        $stmt = $conn->prepare("INSERT INTO expenses (title, amount, category, date) VALUES (?,?,?,?)");
        $stmt->bind_param("sdss", $title, $amount, $category, $date);
        $stmt->execute();
        $stmt->close();
    }
}


$result = $conn->query("SELECT * FROM expenses ORDER BY date DESC");

$total = $conn->query("SELECT SUM(amount) as total FROM expenses")->fetch_assoc()['total'];
?>
<link rel="stylesheet" href="ExpenseTracker.css">
<div class="container">
    <h1>Expense Tracker</h1>
    <h3>Total Expenses: $<?=number_format($total,2)?></h3>

    <form method="POST">
        <input type="text" name="title" placeholder="Expense Title" required>
        <input type="number" step="0.01" name="amount" placeholder="Amount" required>
        <input type="text" name="category" placeholder="Category" required>
        <input type="date" name="date" required>
        <button name="add">Add Expense</button>
    </form>

    <table>
        <tr>
            <th>Title</th>
            <th>Amount</th>
            <th>Category</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?=htmlspecialchars($row['title'])?></td>
            <td>$<?=number_format($row['amount'],2)?></td>
            <td><?=htmlspecialchars($row['category'])?></td>
            <td><?=htmlspecialchars($row['date'])?></td>
            <td>
                <a href="edit.php?id=<?=$row['id']?>">Edit</a> |
                <a href="delete.php?id=<?=$row['id']?>" onclick="return confirm('Delete this expense?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
