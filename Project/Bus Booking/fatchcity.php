<?php
include 'config.inc.php'; // Database configuration

if (isset($_GET['state_name']) && !empty($_GET['state_name'])) {
    $state_name = $_GET['state_name']; // Get the state name from the request

    // Query to fetch cities for the given state
    $query = "
        SELECT cid, cname 
        FROM city 
        WHERE state_id = (
            SELECT sid 
            FROM states 
            WHERE name = ?
        )
    ";

    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("s", $state_name);
        $stmt->execute();
        $result = $stmt->get_result();

        $cities = [];
        while ($row = $result->fetch_assoc()) {
            $cities[] = $row;
        }

        header('Content-Type: application/json');
        echo json_encode($cities);

        $stmt->close();
    } else {
        echo json_encode(["error" => "SQL query preparation failed."]);
    }
} else {
    echo json_encode(["error" => "State name not provided."]);
}

mysqli_close($conn);
?>
