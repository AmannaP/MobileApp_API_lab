<?php
# This file is responsible for fetching all movie 
# records from the database and returning them in JSON format.
header("Content-Type: application/json");
include("db_config.php");

# Fetch all movies from the database
$sql = "SELECT id, title, genre, duration, release_year, director FROM movies";
$result = $conn->query($sql);

# Initialize an array to hold the movie records
$movies = [];

# Check if there are any records and populate the movies array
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