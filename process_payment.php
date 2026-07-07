<?php

// Process the cash payment
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $amount = $_POST["amount"];

    // Validate and sanitize input data (for example, using filter_var())

    // Process the cash payment (here, we simply display a success message)
    $response = "Cash payment of $" . $amount . " received successfully.";

    // Redirect back to the form with a success message
    header("Location: index.html?success=" . urlencode($response));
    exit();
} else {
    // Redirect back to the form with an error message
    $error_message = "Error: Invalid request.";
    header("Location: index.html?error=" . urlencode($error_message));
    exit();
}

?>
