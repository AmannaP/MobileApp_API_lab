<?php
# The following code is for the delete action of the API. 
# It deletes a movie record based on the provided ID. 
# The code checks if the request method is POST, 
# retrieves the ID from the POST data, and executes 
# a DELETE SQL query to remove the record from the database. 
# It returns a JSON response indicating success or failure of the operation.
header("Content-Type: application/json");
include("db_config.php");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    
    // First: Fetch the title so we can show it in the response
    $title_query = "SELECT title FROM movies WHERE id = ?";
    $t_stmt = $conn->prepare($title_query);
    $t_stmt->bind_param("i", $id);
    $t_stmt->execute();
    $result = $t_stmt->get_result();
    $movie = $result->fetch_assoc();
    $deleted_title = $movie['title'] ?? "Unknown";
    $t_stmt->close();


    # prepare and execute the delete query
    $sql = "DELETE FROM movies WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $id = $_GET['id'] ?? null;
    $stmt->bind_param("i", $id);
    $stmt->execute();

# check if the delete was successful
if ($stmt->affected_rows > 0) {
    echo json_encode([
    "success" => true,
    # add the movie title to the success message
    "message" => "Movie '$deleted_title' deleted successfully"
    ]);
} else {
    echo json_encode([
    "success" => false,
    "error" => "Movie not found or could not be deleted"
    ]);
}
$stmt->close();

}
$conn->close();
?>