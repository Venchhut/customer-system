<?php
include("../config/db.php");
// Validate input
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

header('Content-Type: application/json');

if($id <= 0){
    echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
    exit;
}

$sql = "DELETE FROM customers WHERE id=?";
if(db_execute($sql, "i", [$id])){
  echo json_encode(['success' => true, 'message' => 'Customer deleted.']);
} else {
  echo json_encode(['success' => false, 'message' => 'Delete failed.']);
}
?>

