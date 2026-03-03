
<?php

$conn = new mysqli("localhost", "root",'', "customer_system");

if($conn -> connect_error){

die("Connection failed: ". $conn -> connect_error);

}


function db_execute($sql, $types = '', $params = []) {
    global $conn;
    
    $stmt = $conn->prepare($sql);
    if(!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    if(!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    return $stmt->execute();
}

function db_fetch($sql, $types = '', $params = []) {
    global $conn;

    // $conn -> prepare($sql): it prepares an sql query for safe execution with parameters, preventing SQL injection attacks.
    $stmt = $conn->prepare($sql);
    if(!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    if(!empty($params)) {
        // bind_param($types,...$params): it binds values to the ? placeholders in the 
        // SQL query with their data types, make the query safe before execution.
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();

    // This retrieves the result set produced by executing a prepared SELECT statement.
    $result = $stmt->get_result();
    
    if($result->num_rows === 1) {
        // it pulls the next row from a mysqli_result as an associative array.
        return $result->fetch_assoc();

        
    } else {
        $data = [];
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
}


/**
 * Return the first column of the first row of a SELECT query.
 * Useful for scalar results such as COUNT(), SUM(), etc.
 *
 * @param string $sql    SQL query with ? placeholders
 * @param string $types  Data types for bind_param (s,i,d...)
 * @param array  $params Parameters to bind
 * @return mixed         Scalar value or null if no rows
 */


function db_find_row($sql, $types = '', $params = []) {
    $row = db_fetch($sql, $types, $params);
    if (is_array($row)) {
       
        if (array_keys($row) === range(0, count($row) - 1)) {
            return $row[0] ?? null;
        }
        return $row;
    }
    return null;
}

function db_multi_find_row($sql, $types = '', $params = []) {
    $rows = db_fetch($sql, ['fetch_mode'=> 'obj'], $params);
    return $rows;
}


?>