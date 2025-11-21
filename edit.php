<?php
include "db.php";
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch existing
$stmt = $conn->prepare("SELECT * FROM expenses WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$res){ die("Expense not found."); }

// Update
if(isset($_POST['update'])){
    $title = trim($_POST['title']);
    $amount = floatval($_POST['amount']);
    $category = trim($_POST['category']);
    $date = $_POST['date'];

    $stmt = $conn->prepare("UPDATE expenses SET title=?, amount=?, category=?, date=? WHERE id=?");
    $stmt->bind_param("sdssi",$title,$amount,$category,$date,$id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit();
}
?>
<link rel="stylesheet" href="ExpenseTracker.css">
<div class="container">
    <h1>Edit Expense</h1>
    <form method="POST">
        <input type="text" name="title" value="<?=htmlspecialchars($res['title'])?>" required>
        <input type="number" step="0.01" name="amount" value="<?=$res['amount']?>" required>
        <input type="text" name="category" value="<?=htmlspecialchars($res['category'])?>" required>
        <input type="date" name="date" value="<?=$res['date']?>" required>
        <button name="update">Update Expense</button>
    </form>
    <p><a href="index.php">Back</a></p>
</div>
