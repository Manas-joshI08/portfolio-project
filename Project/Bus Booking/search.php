<?php
include 'config.inc.php';

if (isset($_GET['type']) && isset($_GET['query'])) {
    $type = $_GET['type'];
    $query = $_GET['query'];

    if ($type === 'states') {
        $stmt = $conn->prepare("SELECT DISTINCT states FROM locations WHERE states LIKE ?");
        $likeQuery = "%$query%";
        $stmt->bind_param("s", $likeQuery);
    } elseif ($type === 'city' && isset($_GET['state'])) {
        $states = $_GET['state'];
        $stmt = $conn->prepare("SELECT DISTINCT city FROM locations WHERE states = ? AND city LIKE ?");
        $likeQuery = "%$query%";
        $stmt->bind_param("ss", $states, $likeQuery);
    } elseif ($type === 'pickup' && isset($_GET['state']) && isset($_GET['city'])) {
        $states = $_GET['state'];
        $city = $_GET['city'];
        $stmt = $conn->prepare("SELECT DISTINCT pickup_point FROM locations WHERE states = ? AND city = ? AND pickup_point LIKE ?");
        $likeQuery = "%$query%";
        $stmt->bind_param("sss", $states, $city, $likeQuery);
    } else {
        echo json_encode([]);
        exit();
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $locations = array();
    while ($row = $result->fetch_assoc()) {
        if ($type === 'states') {
            $locations[] = $row['states'];
        } elseif ($type === 'city') {
            $locations[] = $row['city'];
        } elseif ($type === 'pickup') {
            $locations[] = $row['pickup_point'];
        }
    }

    echo json_encode($locations);
    $stmt->close();
}

$conn->close();
?>
