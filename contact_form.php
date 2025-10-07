<?php
session_start();
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
// Clear the messages after displaying
unset($_SESSION['success_message'], $_SESSION['error_message']);
?>

<!-- Your HTML form here -->
<?php if ($success_message): ?>
    <div class="success"><?php echo $success_message; ?></div>
<?php endif; ?>