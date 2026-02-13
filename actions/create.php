<?php
# This file is responsible for creating 
# a new movie record in the database.
header("Content-Type: application/json");
include("db_config.php"); 

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Retrieve data from POST body
    $title = $_POST['title'] ?? null;
    $genre = $_POST['genre'] ?? null;
    $duration = $_POST['duration'] ?? null;
    $director = $_POST['director'] ?? null;
    $release_year = $_POST['release_year'] ?? null;

    # Validate required fields
    if (!$title || !$genre || !$duration || !$director || !$release_year) {
        echo json_encode(["success" => false, "error" => "All fields are required"]);
        exit;
    }

    // Prepare SQL query to prevent SQL injection
    $sql = "INSERT INTO movies (title, genre, duration, director, release_year) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $title, $genre, $duration, $director, $release_year);
        if ($stmt->execute()) {
        // Required success response format
        echo json_encode(["success" => true,
            "data" => [
                "title" => $title,
                "genre" => $genre,
                "duration" => $duration,
                "director" => $director,
                "release_year" => $release_year
            ]
        ]);
    } else {
        echo json_encode(["success" => false, "error" => $stmt->error]);
    }
    
    # Close the statement
    $stmt->close();
} else {
    # Invalid request method
    echo json_encode(["success" => false, "error" => "Invalid request method. Use POST."]);
}

$conn->close();
?>