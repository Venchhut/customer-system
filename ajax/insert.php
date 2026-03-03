<?php
include("../config/db.php");
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

header('Content-Type: application/json');

if($name === '' || $email === '' || $phone === ''){
	echo json_encode(['success' => false, 'message' => 'All fields are required.']);
	exit;
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
	echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
	exit;
}

$sql = "INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)";
if(db_execute($sql, "sss", [$name, $email, $phone])){
	echo json_encode(['success' => true, 'message' => 'Customer added.']);
} else {
	echo json_encode(['success' => false, 'message' => 'Insert failed.']);
}
?>