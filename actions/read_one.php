<?php
# This file is responsible for fetching a 
# single movie record based on the provided ID 
# and returning it in JSON format.
header("Content-Type: application/json");
include("db_config.php");

$sql = "SELECT * FROM movies WHERE id = ?";
$stmt = $conn->prepare($sql);
$id = $_GET['id'] ?? null;
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

# Initialize an array to hold the movie record
$movies = [];

# Check if there is a record and populate the movies array
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $movies[] = $row;
    }
}

// Successful response 
echo json_encode([
    "success" => true,
    "data" => $movies
]);

$conn->close();
?>