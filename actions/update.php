<?php
# This file is responsible for updating an existing
# movie record in the database.
header("Content-Type: application/json");
include("db_config.php"); 

// Check if it's a POST request and that an ID is provided
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Retrieve data from POST body
    $id = $_POST['id'] ?? null;
    if (!$id) {
        echo json_encode(["success" => false, "error" => "ID is required for update"]);
        exit;
    }

    // Fetch current data first to avoid overwriting with blanks
    $stmt_fetch = $conn->prepare("SELECT * FROM movies WHERE id = ?");
    $stmt_fetch->bind_param("i", $id);
    $stmt_fetch->execute();
    $result = $stmt_fetch->get_result();
    $current = $result->fetch_assoc();
    $stmt_fetch->close();

    if (!$current) {
        echo json_encode(["success" => false, "error" => "not found"]);
        exit;
    }

    // Use the new value if provided, otherwise keep the old one
    // This prevents the "Undefined array key" warnings
    $title = $_POST['title'] ?? $current['title'];
    $genre = $_POST['genre'] ?? $current['genre'];
    $duration = $_POST['duration'] ?? $current['duration'];
    $release_year = $_POST['release_year'] ?? $current['release_year'];

    // Update query mapping the table columns to the POST parameters based on the provided ID [cite: 86]
    $sql = "UPDATE movies SET title=?, genre=?, duration=?, release_year=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiii", $title, $genre, $duration, $release_year, $id);
    
    if ($stmt->execute()) {
        // Required success response format [cite: 100]
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "error" => "Invalid request method"]);
}

$conn->close();
?>