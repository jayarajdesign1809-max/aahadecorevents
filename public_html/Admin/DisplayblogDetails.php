<?php
    $servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
    $username = "u836698313_jayaraj";  // Found in your panel
    $password = "Jayaraj@0606"; // You need to check this in your hosting panel
    $database = "u836698313_aahadecorevent"; // Found in your panel

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);
    
    
    $selectquery = "SELECT COUNT(id) AS total FROM blog WHERE status=1  ";
    $result = $conn->query($selectquery);
    $row = $result->fetch_assoc();

    $response['totalcount']=$row['total'];
    if($row['total']>=1)
    {
        $selectquery = "SELECT id,blogtite,blogcontent,Category FROM blog WHERE status=1  ";
        $result = $conn->query($selectquery);
        $data = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// echo "<pre>";
// print_r($data);
// echo "</pre>";

$response['DATA'] = $data;
    }

    echo json_encode($response);
?>