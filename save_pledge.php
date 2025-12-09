<?php
// Include database connection file
require_once "config.php"; 

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. Process User Details and Privacy ---
    
    // Sanitize and validate inputs
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));

    /* Determine the privacy setting. The hidden field 'is_public' sends the final value.
    Value '1' = Public (Default/Unchecked)
    Value '0' = Private (Checked)
    */
    $is_public = isset($_POST['is_public']) ? (int)$_POST['is_public'] : 1; 


    // --- 2. Process the Checkbox Values into a Single String ---
    
    // The pledges are now sent as a PHP array named 'pledges[]'
    if (isset($_POST['pledges']) && is_array($_POST['pledges'])) {
        // Collect and sanitize the pledge values (e.g., ['reusable_bag', 'unplug', ...])
        $sanitized_pledges = array_map(function($pledge_value) use ($conn) {
            return $conn->real_escape_string(trim($pledge_value));
        }, $_POST['pledges']);

        // Combine selected pledges into a single comma-separated string for saving
        // This will save the values exactly as pledge.php needs to map them back later.
        $pledge_details = implode(", ", $sanitized_pledges);
    } else {
        $pledge_details = ""; // Save an empty string if no pledges were selected
    }


    // --- 3. Prepare and Execute INSERT Statement ---

    $sql = "INSERT INTO green_pledges (name, email, pledge_details, is_public, pledge_date) VALUES (?, ?, ?, ?, NOW())";

    if ($stmt = $conn->prepare($sql)) {
        // Bind variables: three strings (name, email, details) and one integer (is_public)
        $stmt->bind_param("sssi", $param_name, $param_email, $param_pledge_details, $param_is_public);
        
        // Set parameters
        $param_name = $name;
        $param_email = $email;
        $param_pledge_details = $pledge_details;
        $param_is_public = $is_public;

     if ($stmt->execute()) {
            // Success: Close resources, then redirect, passing an alert flag
            $stmt->close(); 
            header("Location: pledge.php?alert=success");
            exit(); 
        }else {
            // Failure
            error_log("Database Error: " . $stmt->error); // Log the error for debugging
            echo "Oops! Something went wrong saving the pledge. Please check the server logs.";
            $stmt->close(); 
        }
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}

// Close connection properly when the script finishes its job.
if (isset($conn)) {
    $conn->close();
}
?>