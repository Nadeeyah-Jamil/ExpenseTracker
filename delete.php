<?php
include "db.php";
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id>0){
    $stmt = $conn->prepare("DELETE FROM expenses WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
}
header("Location: index.php");
exit();
