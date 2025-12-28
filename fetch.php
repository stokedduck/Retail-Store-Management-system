<?php

require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';


$pid = $_POST['pid'];


$sql = "SELECT op_rate FROM `product` WHERE productId = '$pid'";
$result = mysqli_query($mysqli, $sql);
while ($rows = mysqli_fetch_array($result)) {
    
    $data['rate'] = $rows['op_rate'];
}

echo json_encode($data);

?>
