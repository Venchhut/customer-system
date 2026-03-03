<?php
include("../config/db.php");

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

/**
 * Checks if a variable is set and is not null
 * 
 * isset() is used to determine if a variable is declared and 
 * differs from null. It returns a boolean value:
 * - TRUE if the variable exists and has a non-null value
 * - FALSE if the variable doesn't exist, is null, or is unset
 * 
 * Common use cases:
 * - Validating form input data
 * - Checking if array keys exist before accessing them
 * - Conditional logic based on variable existence
 * 
 * Note: isset() can check multiple variables at once and returns
 * TRUE only if all of them are set and not null
 * 
 * @return bool
 */


$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

header('Content-Type: application/json');

if($id <= 0){
    echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
    exit;
}

if($name === '' || $email === '' || $phone === ''){
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}


$sql = "UPDATE customers SET name=?, email=?, phone=? WHERE id=?";
if(db_execute($sql, "sssi", [$name, $email, $phone, $id])){
  echo json_encode(['success' => true, 'message' => 'Customer updated.']);
} else {
  echo json_encode(['success' => false, 'message' => 'Update failed.']);
}
?>