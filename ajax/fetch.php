<?php
include("../config/db.php");

/*
s = string
i = integer
d = decimal/float
b = blob
*/

if(isset($_POST['id'])){
    $id = (int) $_POST['id'];
    $data = db_fetch("SELECT * FROM customers WHERE id=?", "i", [$id]);
    echo json_encode($data);
} else {
    $data = db_fetch("SELECT * FROM customers");
    echo json_encode(["data" => $data]);
}
?>