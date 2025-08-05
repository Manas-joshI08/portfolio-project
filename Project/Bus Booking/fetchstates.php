<?php
include 'config.inc.php'; // Database configuration

// Fetch all states
$query = "SELECT sid, name FROM states";
$result = mysqli_query($conn, $query);

if (!$result) {
    die(json_encode(["error" => "Failed to fetch states: " . mysqli_error($conn)]));
}

$states = [];
while ($row = mysqli_fetch_assoc($result)) {
    $states[] = $row;
}

header('Content-Type: application/json');
echo json_encode($states);

mysqli_close($conn);
?>
