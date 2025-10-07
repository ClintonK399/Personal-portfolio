<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT password FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
      $stmt->bind_result($hashed_password);
      $stmt->fetch();

      if (password_verify($password, $hashed_password)) {
        // ✅ Redirect to home page
        header("Location: index.html");
        exit();
      } else {
        echo "Invalid password.";
      }
    } else {
      echo "User not found.";
    }

    $stmt->close();
  } else {
    echo "Please fill in both username and password.";
  }
}

$conn->close();
?>

