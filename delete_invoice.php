<?php
include 'db.php';

// Check if invoice number is provided
if(isset($_POST['invoice_number'])) {
    // Prepare and execute the delete query
    $invoice_number = $_POST['invoice_number'];
    $delete_query = "DELETE FROM invoices WHERE invoice_number = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("s", $invoice_number);
    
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
    // Handle if invoice number is not provided
    echo json_encode(array('status' => 'error', 'message' => 'Invoice number not provided.'));
}
?>
