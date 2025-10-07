<?php
include 'db.php';

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $password);

try {
  if ($stmt->execute()) {
    // ✅ Show success message and redirect after 3 seconds
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
      <meta charset='UTF-8'>
      <title>Signup Success</title>
      <script>
        setTimeout(function() {
          window.location.href = 'login.php';
        }, 3000);
      </script>
      <style>
        body {
          font-family: Arial, sans-serif;
          background-color: #f0f4f8;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
        }
        .message-box {
          background: white;
          padding: 2rem;
          border-radius: 8px;
          box-shadow: 0 4px 12px rgba(0,0,0,0.1);
          text-align: center;
        }
        .message-box a {
          color: #007bff;
          text-decoration: none;
        }
      </style>
    </head>
    <body>
      <div class='message-box'>
        <h2>Signup successful!</h2>
        <p>Redirecting to login page...</p>
        <p>If you're not redirected, <a href='login.php'>click here</a>.</p>
      </div>
    </body>
    </html>";
  } else {
    echo "Signup failed. Please try again.";
  }
} catch (mysqli_sql_exception $e) {
  if ($e->getCode() == 1062) {
    if (str_contains($e->getMessage(), 'username')) {
      echo "Username already taken.";
    } elseif (str_contains($e->getMessage(), 'email')) {
      echo "Email already registered.";
    } else {
      echo "Duplicate entry detected.";
    }
  } else {
    echo "Error: " . $e->getMessage();
  }
}

$stmt->close();
$conn->close();
?>


