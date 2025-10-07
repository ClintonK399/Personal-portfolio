<?php
// ... your existing database code ...

if ($stmt->execute()) {
    session_start();
    $_SESSION['success_message'] = "Message sent successfully!";
} else {
    session_start();
    $_SESSION['error_message'] = "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

// Redirect back to form page
header("Location: contact_form.php");
exit();
?>