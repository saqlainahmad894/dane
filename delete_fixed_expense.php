<?php
include 'db.php';

// Check if the expense name is provided
if(isset($_POST['name'])) {
    // Prepare and execute the delete query
    $expenseName = $_POST['name'];
    $delete_query = "DELETE FROM fixed WHERE name = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("s", $expenseName);
    
    // Execute the delete query
    if($stmt->execute()) {
        // Success message
        echo json_encode(array('status' => 'success'));
    } else {
        // Error message
        echo json_encode(array('status' => 'error', 'message' => 'Failed to execute delete query: ' . $stmt->error));
    }

    // Close statement and database connection
    $stmt->close();
    $conn->close();
} else {
    // Handle if expense name is not provided
    echo json_encode(array('status' => 'error', 'message' => 'Expense name not provided.'));
}
?>
